Bahg Aldiaa Management System 🕌📖

Bahg Aldiaa (Splendor of Light) is a specialized Educational Management System (EMS) built with the Laravel framework. Designed primarily for educational centers and Quranic schools, the platform streamlines the administration of students, educational circles (Halaqat), and financial operations within a secure and organized digital environment.

🌟 Core Modules & Functionalities

1. Student & Academic Management 👨‍🎓

Comprehensive Profiles: Detailed tracking of student information, academic levels, and educational progress.

Circle (Halaqa) Management: Organizing students into specific educational groups led by dedicated instructors.

Attendance Tracking: Daily logging of student presence and absence across different educational sessions.

2. Progress & Evaluation System 📈

Achievement Records: Specialized modules for tracking memorization, revision, and academic grades.

Evaluation Reports: Generating performance reports for students to monitor their growth over time.

3. Financial Management 💰

Fees & Payments: Managing student tuition fees, tracking payments, and identifying outstanding balances.

Expenditure Tracking: Internal accounting module to monitor center expenses and financial health.

Receipt Generation: Automated creation of financial records for every transaction.

4. Staff & Instructor Portal 👨‍🏫

Teacher Assignments: Linking instructors to specific classes or circles.

Payroll & Salaries: Managing staff compensation and financial records.

🛠 Technical Stack

Backend: Laravel 10.x

Database: MySQL (Relational schema managing Students, Teachers, Circles, and Financial logs).

Architecture: MVC Pattern with a focus on data integrity for financial transactions.

Frontend: Responsive Blade templates with a clean, professional UI tailored for administrative use.

🚀 Installation & Setup

Clone the Repository:

git clone [https://github.com/JoudyKh/Bahg-Aldiaa.git](https://github.com/JoudyKh/Bahg-Aldiaa.git)
cd Bahg-Aldiaa


Backend Setup:

composer install
cp .env.example .env
php artisan key:generate


Database Configuration:

Setup your database in .env.

Run migrations and seeders:

php artisan migrate --seed


Frontend Assets:

npm install && npm run dev


Start:

php artisan serve


📂 Engineering Insights

Financial Integrity: Implementation of precise decimal handling and transaction logging for fees and expenses.

Complex Relationships: Managing many-to-many and one-to-many relationships between Students, Circles, and Instructors.

Data Security: Strict role-based access control (RBAC) to ensure financial and personal data is only accessible to authorized personnel.

👩‍💻 Developer

Joudy Alkhatib

GitHub: @JoudyKh

LinkedIn: Joudy Alkhatib

Bahg Aldiaa - Empowering Education Through Systematic Management.
