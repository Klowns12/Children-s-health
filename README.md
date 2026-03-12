# Baby-Health-Care
Kids Development Monitoring And Analysing System to keep track of kids Feeding, Sleeping, Growing (Height, Weight, Head circumference), Skills and Vaccinations.
Parents can provide information about their children using an android app and Doctors can monitor and analyze information for there patients using a Web App.
The two apps have real-time notification systems, rating system, and real-time charts to make it super easy for parents and doctors to interact with it.<br>

Using:<br>
Web App: Nodejs, Codeigniter, AngularJs, HTML, CSS3<br>
Android App: Java<br>
Database: Mysql, Sqlit<br>
Communication: Socket io, AJAX<br>

![Alt text](Screenshots/w1.png?raw=true "1")
![Alt text](Screenshots/w2.png?raw=true "2")
![Alt text](Screenshots/w3.png?raw=true "3")
![Alt text](Screenshots/w4.png?raw=true "4")
![Alt text](Screenshots/w5.png?raw=true "5")
![Alt text](Screenshots/a1.png?raw=true "a1")
![Alt text](Screenshots/a2.png?raw=true "a2")
![Alt text](Screenshots/a3.png?raw=true "a3")
![Alt text](Screenshots/a4.png?raw=true "a4")
![Alt text](Screenshots/a5.png?raw=true "a5")

## วิธีการรันโปรเจค (How to Run)

### Web App (ระบบสำหรับแพทย์)
1. **ฐานข้อมูล (Database)**: 
   - ติดตั้งและเปิดใช้งาน MySQL (เช่น ผ่านโปรแกรม XAMPP)
   - สร้าง Database ชื่อว่า `baby_health_care` จากนั้นทำการ Import ไฟล์ฐานข้อมูลจาก `Web App/__database/db.sql`
2. **Node.js Socket Server**: 
   - เปิด Command Prompt หรือ Terminal แล้วไปที่โฟลเดอร์ `Web App`
   - รันคำสั่ง `npm install` เพื่อติดตั้ง dependencies
   - รันคำสั่ง `node server.js` (เพื่อให้ระบบแจ้งเตือนแชททำงานที่พอร์ต 3000)
3. **Web Application (PHP CodeIgniter)**:
   - รันโปรเจคผ่าน XAMPP โดยย้ายโฟลเดอร์ `Web App` ไปไว้ใน `htdocs`
   - หรือรันผ่านคำสั่ง PHP: เปิด Command Prompt ในโฟลเดอร์ `Web App` แล้วพิมพ์ `D:\xampp\php\php.exe -S localhost:8000` (เปลี่ยนไดรฟ์เป็นไดรฟ์ที่คุณติดตั้ง XAMPP)
   - เปิดเว็บบราวเซอร์ของคุณแล้วไปที่ `http://localhost:8000`

### Android App (แอปพลิเคชันฝั่งผู้ปกครอง)
1. เปิดโปรแกรม **Android Studio**
2. เลือกเปิดโปรเจค (Open an existing project) แล้วเลือกโฟลเดอร์ `Android App`
3. รอให้ Gradle ทำการ Sync โปรเจคจนเสร็จสมบูรณ์
4. กดปุ่ม Run แอปพลิเคชันบน Emulator หรือทดสอบกับเครื่องมือถือ Android จริงได้เลย
