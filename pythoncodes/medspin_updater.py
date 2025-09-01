import pymysql
import paho.mqtt.client as mqtt
import json
import datetime
import pytz
import time
import subprocess

TZ = pytz.timezone('Asia/Singapore')

def get_db_connection():
    return pymysql.connect(
        host='localhost',
        user='root',
        password='',
        database='medspin',
        autocommit=True
    )

conn = get_db_connection()
cursor = conn.cursor()

def reconnect_db():
    global conn, cursor
    try:
        conn.ping(reconnect=True)
        cursor = conn.cursor()
    except:
        print("Reconnecting to database...")
        conn = get_db_connection()
        cursor = conn.cursor()

# ----------------------------
# Email Sending
# ----------------------------
def send_email_receivers():
    
    receivers = get_email_receivers()

    """Trigger PHP script to send an email; only pass the receivers."""
    php_exe_path = r"C:\xampp\php\php.exe"
    php_script_path = r"C:\xampp\htdocs\medspin\send_email_last_med.php"
    
    try:
        # Option A: send as an object with a 'receivers' key (recommended)
        payload = {"receivers": receivers}
        # Option B (alternative): send the raw list
        # payload = receivers

        process = subprocess.Popen(
            [php_exe_path, php_script_path],
            stdin=subprocess.PIPE,
            stdout=subprocess.PIPE,
            stderr=subprocess.PIPE
        )
        stdout, stderr = process.communicate(input=json.dumps(payload).encode())

        if process.returncode == 0:
            print("✅ Email sent successfully.")
            if stdout:
                print(stdout.decode())
        else:
            print("❌ Email sending failed.")
            if stderr:
                print(stderr.decode())
    except Exception as e:
        print("Error in send_email_receivers:", e)

def get_email_receivers():
    """Fetch email addresses from the database"""
    reconnect_db()
    try:
        cursor.execute("SELECT send_to FROM email")
        rows = cursor.fetchall()
        return [row[0] for row in rows] if rows else []
    except Exception as e:
        print("Error fetching email receivers:", e)
        return []

def on_connect(client, userdata, flags, rc):
    print(f"Connected with result code {rc}")
    client.subscribe("MEDSPIN/MedicineTaken")
    client.subscribe("MEDSPIN/LastMedTaken")
    client.subscribe("MEDSPIN-001/init")

def on_message(client, userdata, message):
    print(f"Message received on topic: {message.topic}")
    if message.topic == "MEDSPIN/MedicineTaken":
        msg_main = str(message.payload.decode("utf-8"))
        update_database_and_publish_next(msg_main)
    elif message.topic == "MEDSPIN/LastMedTaken":
        msg_main = str(message.payload.decode("utf-8"))
        send_email_receivers()
    elif message.topic == "MEDSPIN-001/init":
        msg_main = str(message.payload.decode("utf-8"))
        
        next_med = get_next_medicine(datetime.datetime.now(TZ))
        payload = json.dumps(next_med)
        client.publish("MEDSPIN/MedicineData", payload, qos=1, retain=True)
        print(f"Published next medicine: {payload}")

def parse_time_hms(s: str) -> datetime.time:
    # intake_time is stored as 'HH:MM:SS' (varchar). Be forgiving if seconds missing.
    try:
        return datetime.time.fromisoformat(s)
    except ValueError:
        # Try HH:MM fallback
        return datetime.datetime.strptime(s, "%H:%M").time()

def get_next_medicine(now_dt: datetime.datetime):
    """
    Returns a dict: {id, name, dosage, intake_time, image, when_iso}
    where 'when_iso' is the *next occurrence* datetime in ISO string (local GMT+8).
    """
    reconnect_db()
    cursor.execute("SELECT id, name, intake_time, dosage, image FROM medicine")
    rows = cursor.fetchall()

    if not rows:
        return None

    today = now_dt.date()

    candidates = []
    for (mid, name, intake_time, dosage, image) in rows:
        try:
            t = parse_time_hms(intake_time)
        except Exception:
            # Skip malformed times
            continue

        # Build today's datetime for this intake_time
        dt_today = TZ.localize(datetime.datetime.combine(today, t))
        if dt_today >= now_dt:
            when = dt_today
        else:
            # schedule for tomorrow
            when = dt_today + datetime.timedelta(days=1)

        candidates.append((when, mid, name, dosage, intake_time, image))

    if not candidates:
        return None

    # Pick the earliest upcoming
    candidates.sort(key=lambda x: x[0])
    when, mid, name, dosage, intake_time, image = candidates[0]

    return {
        "id": mid,
        "name": name,
        "dosage": dosage,
        "intake_time": intake_time,          # as configured in DB
        "when_iso": when.strftime("%Y-%m-%d %H:%M:%S%z"),
        "image": image
    }

def update_database_and_publish_next(msg_main):
    reconnect_db()
    gmt8_time = datetime.datetime.now(TZ)
    timestamp = gmt8_time.strftime('%Y-%m-%d %H:%M:%S')  # time taken

    try:
        json_msg_main = json.loads(msg_main)
        name = json_msg_main["name"]
        dosage = json_msg_main["dosage"]
        intake_time = json_msg_main["intake_time"]

        insert_query = "INSERT INTO `history` (name, intake_time, dosage, time_taken) VALUES (%s, %s, %s, %s)"
        cursor.execute(insert_query, (name, intake_time, dosage, timestamp))
        conn.commit()
        print("Insert Success")
        client.publish("MEDSPIN/WebUpdate", "Database update successful", qos=1, retain=False)

        # ---- NEW: publish next medicine to take ----
        next_med = get_next_medicine(datetime.datetime.now(TZ))
        if next_med is not None:
            payload = json.dumps(next_med)
            client.publish("MEDSPIN/MedicineData", payload, qos=1, retain=True)
            print(f"Published next medicine: {payload}")
        else:
            # Optional: clear retained if nothing to show
            client.publish("MEDSPIN/MedicineData", json.dumps({"status": "no_medicine_scheduled"}), qos=1, retain=True)
            print("No upcoming medicine found.")

    except Exception as e:
        print(f"Error updating database: {e}")

# MQTT Client setup
client = mqtt.Client()
client.on_connect = on_connect
client.on_message = on_message

username = "****"
password = "****"
client.username_pw_set(username, password)

client.connect("innovph.com", 1883, 60)
client.loop_forever()
