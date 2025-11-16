#!/usr/bin/env python3
"""
โปรแกรมแสดงผลตัวอย่าง
Simple Results Display Program
"""

def display_results():
    """แสดงผลลัพธ์ต่างๆ"""
    print("=" * 50)
    print("🎯 ผลลัพธ์การทำงานของระบบ")
    print("=" * 50)
    print()

    # แสดงข้อมูลระบบ
    print("📊 ข้อมูลระบบ:")
    print(f"   • สถานะ: ✅ ทำงานปกติ")
    print(f"   • เวอร์ชัน: 1.0.0")
    print(f"   • สภาพแวดล้อม: Production")
    print()

    # แสดงผลการคำนวณ
    print("🔢 ผลการคำนวณ:")
    results = {
        "ผลรวม": 100 + 250 + 75,
        "ค่าเฉลี่ย": (100 + 250 + 75) / 3,
        "จำนวนรายการ": 3
    }
    for key, value in results.items():
        print(f"   • {key}: {value:.2f}")
    print()

    # แสดงรายการข้อมูล
    print("📝 รายการข้อมูล:")
    items = [
        {"ชื่อ": "รายการ 1", "สถานะ": "สำเร็จ", "คะแนน": 95},
        {"ชื่อ": "รายการ 2", "สถานะ": "สำเร็จ", "คะแนน": 88},
        {"ชื่อ": "รายการ 3", "สถานะ": "รอดำเนินการ", "คะแนน": 0},
    ]

    for i, item in enumerate(items, 1):
        status_icon = "✅" if item["สถานะ"] == "สำเร็จ" else "⏳"
        print(f"   {i}. {status_icon} {item['ชื่อ']} - {item['สถานะ']} (คะแนน: {item['คะแนน']})")
    print()

    print("=" * 50)
    print("✨ การแสดงผลเสร็จสมบูรณ์")
    print("=" * 50)

if __name__ == "__main__":
    display_results()
