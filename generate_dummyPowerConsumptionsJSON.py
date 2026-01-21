import json
from datetime import datetime, timedelta
import random

# Load schedules.json dan rooms.json
with open('schedules.json', 'r', encoding='utf-8') as f:
    schedules = json.load(f)
with open('rooms.json', 'r', encoding='utf-8') as f:
    rooms = json.load(f)

# Buat mapping room_name ke room_id
room_map = {room['room_name']: room['room_id'] for room in rooms}

power_data = []
for sched in schedules:
    room_name = sched['room_name']
    room_id = room_map.get(room_name)
    if not room_id:
        continue
    date = sched['date']
    start = datetime.strptime(f"{date} {sched['start_time']}", "%Y-%m-%d %H:%M:%S")
    end = datetime.strptime(f"{date} {sched['end_time']}", "%Y-%m-%d %H:%M:%S")
    # Generate data per jam
    t = start
    while t <= end:
        power_data.append({
            "room_id": room_id,
            "timestamp": t.strftime("%Y-%m-%d %H:%M:%S"),
            "kwh": round(random.uniform(0.8, 2.5), 2)
        })
        t += timedelta(hours=1)

with open('dummy_power_consumptions.json', 'w', encoding='utf-8') as f:
    json.dump(power_data, f, indent=2, ensure_ascii=False)

print("dummy_power_consumptions.json berhasil digenerate dan sinkron dengan schedules.json & rooms.json.")