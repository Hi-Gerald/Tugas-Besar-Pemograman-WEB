import json
import random
from datetime import datetime, timedelta

# Daftar nama mata kuliah
courses = [
    "Berpikir Kritis", "Bahasa Inggris I", "Kalkulus I", "Berpikir Komputasi", "Matematika Diskrit",
    "Organisasi dan Arsitektur Komputer", "Metode Kreatif Penyelesaian Masalah", "Pengantar Teknologi dan Bisnis Energi",
    "Bahasa Inggris II", "Kalkulus II", "Teori Bahasa dan Automata", "Dasar Pemrograman", "Prak. Dasar Pemrograman",
    "Sistem Operasi", "Prak. Sistem Operasi", "Inovasi dan Kewirausahaan", "Studi Literatur Penulisan Ilmiah",
    "Probabilitas dan Statistika", "Aljabar Linear dan Aplikasinya", "Algoritma dan Struktur Data",
    "Prak. Algoritma dan Struktur Data", "Basis Data", "Prak. Basis Data", "Metode Numerik", "Kecerdasan Artifisial",
    "Rekayasa Perangkat Lunak", "Komputasi Paralel dan Terdistribusi", "Jaringan Komputer", "Prak. Jaringan Komputer",
    "Pemrograman Berorientasi Objek", "Prak. Pemrograman Berorientasi Objek", "Perancangan dan Analisis Algoritma",
    "Analisis dan Perancangan Perangkat Lunak", "Sistem Informasi", "Pemodelan Bidang Energi", "Pengantar Sains Data",
    "Pemrograman Web", "Prak. Pemrograman Web", "Interaksi Manusia dan Komputer", "Kriptografi dan Keamanan Siber",
    "Pemrograman Perangkat Bergerak", "Pembelajaran Mesin", "Prak. Pembelajaran Mesin", "Cipta Karsa",
    "Pembangunan Berkelanjutan"
]

# Load rooms.json
with open('rooms.json', 'r', encoding='utf-8') as f:
    rooms = json.load(f)

# Parameter jadwal
start_date = datetime(2026, 1, 18)
time_slots = [
    ("08:00:00", "10:00:00"),
    ("10:00:00", "12:00:00"),
    ("13:00:00", "15:00:00"),
    ("15:00:00", "17:00:00")
]

schedules = []
for idx, room in enumerate(rooms):
    room_name = room["room_name"]
    # Setiap room minimal 2 jadwal, maksimal 3 (merata)
    n_jadwal = 2 + (1 if idx % 3 == 0 else 0)
    used_courses = random.sample(courses, n_jadwal)
    used_slots = random.sample(time_slots, n_jadwal)
    for j in range(n_jadwal):
        date = (start_date + timedelta(days=idx % 7)).strftime("%Y-%m-%d")
        schedules.append({
            "course_name": used_courses[j],
            "date": date,
            "start_time": used_slots[j][0],
            "end_time": used_slots[j][1],
            "room_name": room_name
        })

# Simpan ke schedules.json
with open('schedules.json', 'w', encoding='utf-8') as f:
    json.dump(schedules, f, indent=2, ensure_ascii=False)

print("schedules.json berhasil digenerate dan sinkron dengan rooms.json.")