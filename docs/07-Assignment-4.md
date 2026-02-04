(5 คะแนน)

![[Pasted image 20251214115927.png]]

# ระบบคำนวณ GPA พร้อม Session Management

- เขียนโปรแกรม PHP ระบบคำนวณเกรดเฉลี่ย (GPA) โดยใช้ Session เก็บข้อมูล รายวิชา เกรด และหน่วยกิต พร้อมตกแต่งด้วย CSS เช่น Tailwind CSS

---

## ข้อ 1: หน้าหลัก (Index)

สร้าง [index.php](vscode-file://vscode-app/Applications/Visual%20Studio%20Code.app/Contents/Resources/app/out/vs/code/electron-browser/workbench/workbench.html) ที่มี:
- เมนูหลักพร้อม 2 ลิงก์: "จัดการรายวิชา" และ "คำนวณ GPA"

---

## ข้อ 2: จัดการรายวิชา (Manage Courses)

สร้าง [manage_courses.php](vscode-file://vscode-app/Applications/Visual%20Studio%20Code.app/Contents/Resources/app/out/vs/code/electron-browser/workbench/workbench.html) ที่มี:
- แบบฟอร์มเพิ่มรายวิชา (ชื่อ + หน่วยกิต)
- ตารางแสดงรายวิชาทั้งหมดพร้อมปุ่มลบ
- เก็บข้อมูลใน `$_SESSION['course_list']` โดยแต่ละรายการมี `name` และ `credit` (หน่วยกิต)

---

## ข้อ 3: เพิ่ม/ลบรายวิชา

สร้าง [add_course.php](vscode-file://vscode-app/Applications/Visual%20Studio%20Code.app/Contents/Resources/app/out/vs/code/electron-browser/workbench/workbench.html) และ [delete_course.php](vscode-file://vscode-app/Applications/Visual%20Studio%20Code.app/Contents/Resources/app/out/vs/code/electron-browser/workbench/workbench.html) ที่:
- [add_course.php](vscode-file://vscode-app/Applications/Visual%20Studio%20Code.app/Contents/Resources/app/out/vs/code/electron-browser/workbench/workbench.html): เพิ่มรายวิชาใหม่ลงใน session
- [delete_course.php](vscode-file://vscode-app/Applications/Visual%20Studio%20Code.app/Contents/Resources/app/out/vs/code/electron-browser/workbench/workbench.html): ลบรายวิชา **แต่ถ้าถูกใช้ในการเพิ่มเกรด(ข้อ4)แล้วจะต้องลบไม่ได้**
---

## ข้อ 4: เพิ่มเกรด

สร้าง [add_grade.php](vscode-file://vscode-app/Applications/Visual%20Studio%20Code.app/Contents/Resources/app/out/vs/code/electron-browser/workbench/workbench.html) ที่มี:
- Dropdown เลือกรายวิชาจาก `course_list`
- Input สำหรับใส่เกรด
- เก็บข้อมูลใน `$_SESSION['courses']` โดยแต่ละรายการมี `name` และ `grade`

---

## ข้อ 5: คำนวณ GPA

สร้าง [gpa_calculator.php](vscode-file://vscode-app/Applications/Visual%20Studio%20Code.app/Contents/Resources/app/out/vs/code/electron-browser/workbench/workbench.html) ที่:
- แสดงตารางเกรดทั้งหมด (รายวิชา, หน่วยกิต, เกรด)
- **คำนวณ GPA แบบ Credit-Weighted**: `GPA = Σ(Grade Point × Credit) / Σ(Credit)`
    - A=4.0, B+=3.5, B=3.0, C+=2.5, C=2.0, D+=1.5, D=1.0, F=0.0
- แสดง Weighted Points (Grade Point × Credit) ในตาราง
- มีปุ่มเพิ่มเกรด และจัดการรายวิชา

---

## ข้อกำหนด

- ✅ ใช้ `session_start()` ในทุกหน้า
- ✅ ไม่ต้องใช้ฐานข้อมูล

## ตัวอย่างหน้าจอ

![[Pasted image 20251216164406.png]]

![[Pasted image 20251216164419.png]]

![[Pasted image 20251216164438.png]]

![[Pasted image 20251216164506.png]]