import pymysql
import paho.mqtt.client as mqtt
import json
import datetime
import pytz
import time
import subprocess

# ----------------------------
# Database Connection
# ----------------------------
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
    except Exception as e:
        print("Reconnecting to database...", e)
        conn = get_db_connection()
        cursor = conn.cursor()

# ----------------------------
# Email Sending
# ----------------------------
def send_email(pyTOphp):
    """Trigger PHP script to send an email notification."""
    php_exe_path = r"C:\xampp\php\php.exe"           # Adjust path if needed
    php_script_path = r"C:\xampp\htdocs\medspin\send_email.php"

    try:
        data_to_pass = json.dumps(pyTOphp)
        process = subprocess.Popen(
            [php_exe_path, php_script_path],
            stdin=subprocess.PIPE,
            stdout=subprocess.PIPE,
            stderr=subprocess.PIPE
        )
        stdout, stderr = process.communicate(input=data_to_pass.encode())

        if process.returncode == 0:
            print("✅ Email sent successfully.")
            if stdout:
                print(stdout.decode())
        else:
            print("❌ Email sending failed.")
            if stderr:
                print(stderr.decode())
    except Exception as e:
        print("Error in send_email:", e)

# ----------------------------
# MQTT Setup
# ----------------------------
def on_connect(client, userdata, flags, rc):
    print(f"Connected with result code {rc}")

def on_disconnect(client, userdata, rc):
    print(f"Disconnected from MQTT broker with result code {rc}. Attempting to reconnect...")
    while True:
        try:
            client.reconnect()
            print("Reconnected successfully.")
            break
        except Exception as e:
            print(f"Reconnection failed: {e}. Retrying in 5 seconds...")
            time.sleep(5)

client = mqtt.Client()
client.on_connect = on_connect
client.on_disconnect = on_disconnect

username = "****"
password = "****"
client.username_pw_set(username, password)

try:
    client.connect("innovph.com", 1883, keepalive=60)
except Exception as e:
    print(f"Failed to connect to MQTT broker: {e}")
    exit(1)

# ----------------------------
# Medicine Intake Checker
# ----------------------------
last_medicine_times = {}  # prevent duplicate alerts in the same minute

def check_medicine_schedule():
    reconnect_db()
    try:
        query = "SELECT id, name, intake_time, dosage FROM medicine"
        cursor.execute(query)
        medicines = cursor.fetchall()

        gmt8_time = datetime.datetime.now(pytz.timezone('Asia/Singapore'))
        current_time_str = gmt8_time.strftime("%H:%M")  # only HH:MM precision

        for med in medicines:
            med_id, name, intake_time, dosage = med
            intake_time_str = intake_time[:5]  # "HH:MM"

            if current_time_str == intake_time_str:
                if last_medicine_times.get(med_id) != current_time_str:
                    print(f"⏰ Medicine Reminder: Take {name} ({dosage}) at {intake_time}")
                    send_medicine_reminder(med_id, name, dosage, intake_time)
                    last_medicine_times[med_id] = current_time_str

    except Exception as e:
        print("An error occurred while checking medicine schedule:", e)

# ----------------------------
# Send Reminder via MQTT + Email
# ----------------------------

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


def send_medicine_reminder(med_id, name, dosage, intake_time):
    try:
        receivers = get_email_receivers()
        if not receivers:
            print("⚠ No email receivers found in DB.")
            return
        
        reminder_data = {
            "id": med_id,
            "name": name,
            "dosage": dosage,
            "intake_time": intake_time,
            "receivers": receivers
        }

        # Send via MQTT
        reminder_json = json.dumps(reminder_data)
        client.publish("MEDSPIN/Reminder", reminder_json)
        print("📡 Reminder sent via MQTT:", reminder_json)

        # Send via Email
        send_email(reminder_data)

    except Exception as e:
        print("Failed to send reminder:", e)

# ----------------------------
# Main Loop
# ----------------------------
if __name__ == "__main__":
    client.loop_start()  # Run MQTT in background

    while True:
        check_medicine_schedule()
        time.sleep(60)  # Check every 1 minute
