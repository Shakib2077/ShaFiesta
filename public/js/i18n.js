/**
 * SHAFIESTA — Client-side i18n (English ↔ Bangla).
 *
 * Strategy: when body[data-locale="bn"], walk every DOM text node and
 * attribute (placeholder, title, aria-label) and replace exact-match keys
 * with Bangla translations. Dynamic content (names, numbers) is untouched.
 *
 * When locale is "en" we restore original English text.
 */
window.SF = window.SF || {};

(function () {
    /* ===== ENGLISH → BANGLA DICTIONARY ===== */
    var D = {
        /* ---- Sidebar ---- */
        "Main": "প্রধান",
        "Dashboard": "ড্যাশবোর্ড",
        "Administration": "প্রশাসন",
        "Students": "শিক্ষার্থী",
        "All Students": "সকল শিক্ষার্থী",
        "Add Student": "শিক্ষার্থী যোগ করুন",
        "Promote Students": "শিক্ষার্থীদের উন্নীত করুন",
        "Recycle Bin": "রিসাইকেল বিন",
        "Academics": "একাডেমিক",
        "Academic Years": "একাডেমিক বছর",
        "Classes": "শ্রেণী",
        "Sections": "শাখা",
        "Subjects": "বিষয়",
        "Attendance": "উপস্থিতি",
        "Mark Attendance": "উপস্থিতি নির্ধারণ",
        "Attendance History": "উপস্থিতির ইতিহাস",
        "Reports": "রিপোর্ট",
        "Analytics": "বিশ্লেষণ",
        "Examination": "পরীক্ষা",
        "Exams": "পরীক্ষা",
        "Enter Marks": "মার্কস প্রবেশ করুন",
        "Finance": "আর্থিক",
        "Fee Invoices": "বেতা ইনভয়েস",
        "Generate Invoices": "ইনভয়েস তৈরি করুন",
        "Operations": "অপারেশন",
        "Notices": "বিজ্ঞপ্তি",
        "Events": "অনুষ্ঠান",
        "Library": "লাইব্রেরি",
        "Settings": "সেটিংস",
        "School Settings": "স্কুল সেটিংস",
        "Class Routine": "ক্লাস রুটিন",
        "Result Analytics": "ফলাফল বিশ্লেষণ",
        "Grading Rules": "গ্রেডিং নিয়ম",
        "Transport": "পরিবহন",
        "Analytics": "বিশ্লেষণ",
        "Finance Dashboard": "আর্থিক ড্যাশবোর্ড",
        "Fee Structures": "ফি কাঠামো",
        "Expenses": "খরচ",
        "Salaries": "বেতন",
        "Classes & Sections": "শ্রেণী ও শাখা",
        "Routine": "রুটিন",
        "Marks": "মার্কস",
        "Results": "ফলাফল",
        "Fees": "ফি",
        "Salary": "বেতন",
        "Notices": "বিজ্ঞপ্তি",
        "Events": "অনুষ্ঠান",
        "Reports": "রিপোর্ট",
        "Analytics": "বিশ্লেষণ",
        "Maintenance": "রক্ষণাবেক্ষণ",
        "Alerts": "সতর্কতা",
        "Performance": "কর্মদক্ষতা",
        "Tools": "টুলস",
        "Import Center": "ইমপোর্ট সেন্টার",
        "Data Quality": "ডাটা কোয়ালিটি",
        "Smart Analytics": "স্মার্ট বিশ্লেষণ",
        "Smart Tools": "স্মার্ট টুলস",
        "Bulk Operations": "বাল্ক অপারেশন",
        "Print Center": "প্রিন্ট সেন্টার",
        "Calendar": "ক্যালেন্ডার",
        "Grading Rules": "গ্রেডিং নিয়ম",
        "System": "সিস্টেম",

        /* ---- Dashboard ---- */
        "Total Students": "মোট শিক্ষার্থী",
        "Total Teachers": "মোট শিক্ষক",
        "Total Classes": "মোট শ্রেণী",
        "Today's Attendance": "আজকের উপস্থিতি",
        "Pending Fees": "বকেয় ফি",
        "Monthly Collection": "মাসিক আদায়",
        "Student Growth": "শিক্ষার্থী বৃদ্ধি",
        "Monthly Fee Collection": "মাসিক ফি আদায়",
        "Attendance Overview": "উপস্থিতি পরিসংখ্যান",
        "Exam Performance": "পরীক্ষার ফলাফল",
        "Quick Actions": "দ্রুত কাজ",
        "Smart Alerts": "স্মার্ট সতর্কতা",
        "Recent Activity": "সাম্প্রতিক কার্যক্রম",
        "Low Attendance Students": "কম উপস্থিতির শিক্ষার্থী",
        "Upcoming Exams": "আসন্ন পরীক্ষা",
        "Upcoming Events": "আসন্ন অনুষ্ঠান",
        "Overdue Library Books": "বকেয় লাইব্রেরি বই",
        "Take Attendance": "উপস্থিতি নিন",
        "Collect Fee": "ফি আদায়",
        "Create Notice": "বিজ্ঞপ্তি তৈরি করুন",
        "Welcome back, Admin": "স্বাগতম, অ্যাডমিন",
        "All": "সকল",
        "Today": "আজ",
        "Monthly Summary (last 6 months)": "মাসিক সারসংক্ষেপ (গত ৬ মাস)",

        /* ---- Topbar / Profile ---- */
        "Notifications": "বিজ্ঞপ্তি",
        "Mark all read": "সব পঠিত করুন",
        "View all notifications": "সকল বিজ্ঞপ্তি দেখুন",
        "No notifications yet": "এখনো কোনো বিজ্ঞপ্তি নেই",
        "Admin Account": "অ্যাডমিন অ্যাকাউন্ট",
        "My Profile": "আমার প্রোফাইল",
        "Change Password": "পাসওয়ার্ড পরিবর্তন করুন",
        "Logout": "লগআউট",
        "Administrator": "অ্যাডমিনিস্ট্রেটর",

        /* ---- Language & Theme ---- */
        "Language": "ভাষা",
        "English": "ইংরেজি",

        /* ---- Form Labels — Global ---- */
        "Name": "নাম",
        "Email": "ইমেইল",
        "Email address": "ইমেইল ঠিকানা",
        "Phone": "ফোন",
        "Phone number": "ফোন নম্বর",
        "Address": "ঠিকানা",
        "Status": "অবস্থা",
        "Actions": "কার্যক্রম",
        "Action": "কার্যক্রম",
        "Search": "অনুসন্ধান",
        "Filter": "ফিল্টার",
        "Reset": "রিসেট",
        "Cancel": "বাতিল",
        "Save Changes": "পরিবর্তন সংরক্ষণ করুন",
        "Save All Marks": "সকল মার্কস সংরক্ষণ করুন",
        "Back": "পেছনে",
        "Edit": "সম্পাদনা",
        "Delete": "মুছুন",
        "Delete Forever": "সবসময়ের জন্য মুছুন",
        "Restore": "পুনরুদ্ধার",
        "Print": "প্রিন্ট",
        "Print / Save PDF": "প্রিন্ট / PDF সংরক্ষণ",
        "Download PDF": "PDF ডাউনলোড",
        "Preview": "পূর্বরূপ",
        "Load": "লোড",
        "Close": "বন্ধ",
        "Submit": "জমা দিন",
        "Apply": "প্রয়োগ করুন",
        "Clear": "পরিষ্কার",
        "New": "নতুন",
        "Upload": "আপলোড",
        "Upload document": "ডকুমেন্ট আপলোড",

        /* ---- Forms — Student ---- */
        "Student": "শিক্ষার্থী",
        "Student ID": "শিক্ষার্থী আইডি",
        "Student ID Card": "শিক্ষার্থীর পরিচয়পত্র",
        "Admission": "ভর্তি",
        "Admission no.": "ভর্তি নম্বর",
        "Admission date": "ভর্তির তারিখ",
        "Full name": "পূর্ণ নাম",
        "Date of birth": "জন্ম তারিখ",
        "Gender": "লিঙ্গ",
        "Male": "পুরুষ",
        "Female": "মহিলা",
        "Blood": "রক্ত",
        "Religion": "ধর্ম",
        "Photo": "ছবি",
        "Profile photo": "প্রোফাইল ছবি",
        "Class": "শ্রেণী",
        "Section": "শাখা",
        "Class & Section": "শ্রেণী ও শাখা",
        "Roll": "রোল",
        "Academic year": "একাডেমিক বছর",
        "Previous school": "পূর্ববর্তী স্কুল",
        "Emergency": "জরুরি",
        "Contact": "যোগাযোগ",
        "Description": "বিবরণ",
        "Capacity": "ক্ষমতা",
        "Room": "কক্ষ",
        "Notes": "নোট",
        "Note": "নোট",

        /* ---- Forms — Teacher/Staff ---- */
        "Teacher": "শিক্ষক",
        "Teacher ID": "শিক্ষক আইডি",
        "Non-Teaching Staff": "অশিক্ষক কর্মী",
        "Staff ID": "কর্মচারী আইডি",
        "Qualification": "যোগ্যতা",
        "Designation": "পদবী",
        "Joining date": "যোগদানের তারিখ",
        "Salary Information": "বেতন তথ্য",
        "Monthly salary": "মাসিক বেতন",
        "Assigned Classes & Subjects": "নির্ধারিত শ্রেণী ও বিষয়",

        /* ---- Forms — Academic ---- */
        "Academic Year": "একাডেমিক বছর",
        "Add Academic Year": "একাডেমিক বছর যোগ করুন",
        "Edit Academic Year": "একাডেমিক বছর সম্পাদনা",
        "Add Class": "শ্রেণী যোগ করুন",
        "Edit Class": "শ্রেণী সম্পাদনা",
        "Add Section": "শাখা যোগ করুন",
        "Edit Section": "শাখা সম্পাদনা",
        "Add Subject": "বিষয় যোগ করুন",
        "Edit Subject": "বিষয় সম্পাদনা",
        "Class teacher": "শ্রেণী শিক্ষক",
        "Start date": "শুরুর তারিখ",
        "End date": "শেষের তারিখ",
        "Active": "সক্রিয়",
        "Inactive": "নিষ্ক্রিয়",
        "Code": "কোড",

        /* ---- Forms — Exam ---- */
        "Add Exam": "পরীক্ষা যোগ করুন",
        "Edit Exam": "পরীক্ষা সম্পাদনা",
        "Schedule Exam": "পরীক্ষা নির্ধারণ",
        "Marks Entry": "মার্কস প্রবেশ",
        "Result Sheet": "ফলাফল শীট",
        "Full marks": "পূর্ণ মার্কস",
        "Pass marks": "পাস মার্কস",
        "Theory": "তত্ত্ব",
        "Practical": "ব্যবহারিক",
        "Obtained": "অর্জিত",
        "Grade": "গ্রেড",
        "Remarks": "মন্তব্য",
        "Due date": "শেষ তারিখ",

        /* ---- Forms — Fee/Finance ---- */
        "Fee title": "ফি শিরোনাম",
        "Amount": "পরিমাণ",
        "Total": "মোট",
        "Subtotal": "উপমোট",
        "Paid": "পরিশোধিত",
        "Due": "বকেয়",
        "Balance Due": "বকেয় ব্যালেন্স",
        "Collected": "সংগৃহীত",
        "Collection": "আদায়",
        "Record Payment": "পেমেন্ট রেকর্ড",
        "Collect Payment": "পেমেন্ট আদায়",
        "Payment History": "পেমেন্ট ইতিহাস",
        "Method": "পদ্ধতি",
        "Invoice": "ইনভয়েস",
        "New Fee Invoice": "নতুন ফি ইনভয়েস",
        "New Invoice": "নতুন ইনভয়েস",
        "Issue Invoice": "ইনভয়েস জারি করুন",
        "All Invoices": "সকল ইনভয়েস",
        "Month": "মাস",
        "From": "থেকে",
        "Amount": "পরিমাণ",
        "Rate": "হার",

        /* ---- Forms — Notice/Event ---- */
        "Add Notice": "বিজ্ঞপ্তি যোগ করুন",
        "Edit Notice": "বিজ্ঞপ্তি সম্পাদনা",
        "Add Event": "অনুষ্ঠান যোগ করুন",
        "Edit Event": "অনুষ্ঠান সম্পাদনা",
        "Title": "শিরোনাম",
        "Published": "প্রকাশিত",
        "Draft": "খসড়া",
        "All Notices": "সকল বিজ্ঞপ্তি",
        "School Events": "স্কুল অনুষ্ঠান",
        "Announcements to the school community": "স্কুল কমিউনিটির জন্য ঘোষণা",
        "Create Notice": "বিজ্ঞপ্তি তৈরি করুন",
        "Latest Notices": "সর্বশেষ বিজ্ঞপ্তি",

        /* ---- Forms — Library ---- */
        "Add Book": "বই যোগ করুন",
        "Edit Book": "বই সম্পাদনা",
        "Book": "বই",
        "Catalog": "তালিকা",
        "Library Catalog": "লাইব্রেরি তালিকা",
        "Titles": "শিরোনাম",
        "Category": "বিভাগ",
        "Copies": "প্রতিলিপি",
        "Available": "উপলব্ধ",
        "Issued": "প্রদত্ত",
        "Overdue": "বকেয়",
        "Returned": "ফেরত",
        "On loan": "ঋণে",
        "Borrower": "ধারক",
        "Due back by": "ফেরত দিতে হবে",
        "Issue & Returns": "প্রদান ও ফেরত",
        "Issue a book": "একটি বই প্রদান করুন",

        /* ---- Profile ---- */
        "Profile": "প্রোফাইল",
        "Personal Details": "ব্যক্তিগত তথ্য",
        "Personal Information": "ব্যক্তিগত তথ্য",
        "Contact & Demographics": "যোগাযোগ ও জনসংখ্যা",
        "Employment": "চাকরি",
        "Employment & Payroll": "চাকরি ও বেতন",
        "Work Assignments": "কাজের নির্ধারণ",
        "Security": "নিরাপত্তা",
        "Profile Information": "প্রোফাইল তথ্য",
        "Current password": "বর্তমান পাসওয়ার্ড",
        "New password": "নতুন পাসওয়ার্ড",
        "Confirm new password": "নতুন পাসওয়ার্ড নিশ্চিত করুন",
        "Update Password": "পাসওয়ার্ড আপডেট",
        "Documents": "ডকুমেন্ট",
        "Document": "ডকুমেন্ট",
        "Student Profile": "শিক্ষার্থীর প্রোফাইল",
        "Academic Journey": "একাডেমিক যাত্রা",
        "Overview": "পরিসংখ্যান",
        "Activity": "কার্যক্রম",
        "Lifecycle": "জীবনচক্র",
        "Promotion History": "উন্নয়নের ইতিহাস",
        "ID Card": "পরিচয়পত্র",
        "Print Card": "কার্ড প্রিন্ট",
        "Download ID Card (PDF)": "পরিচয়পত্র ডাউনলোড (PDF)",
        "Student photo": "শিক্ষার্থীর ছবি",
        "Profile photo": "প্রোফাইল ছবি",
        "Current class": "বর্তমান শ্রেণী",
        "Current section": "বর্তমান শাখা",
        "Current session": "বর্তমান সেশন",
        "Account status": "অ্যাকাউন্ট অবস্থা",

        /* ---- Attendance ---- */
        "Present": "উপস্থিত",
        "Absent": "অনুপস্থিত",
        "Late": "বিলম্বিত",
        "Leave": "ছুটি",
        "Unmarked": "চিহ্নিত হয়নি",
        "Mark All Present": "সকলকে উপস্থিত চিহ্নিত করুন",
        "Marked by": "চিহ্নিত করেছেন",
        "Daily Attendance Report": "দৈনিক উপস্থিতি রিপোর্ট",
        "Monthly Attendance Report": "মাসিক উপস্থিতি রিপোর্ট",
        "Class Attendance Report": "শ্রেণী উপস্থিতি রিপোর্ট",
        "Student Attendance Report": "শিক্ষার্থী উপস্থিতি রিপোর্ট",
        "Attendance Analytics": "উপস্থিতি বিশ্লেষণ",
        "Attendance Reports": "উপস্থিতি রিপোর্ট",
        "Class-wise Attendance": "শ্রেণীভিত্তিক উপস্থিতি",
        "Monthly": "মাসিক",
        "Weekly Overview": "সাপ্তাহিক পরিসংখ্যান",
        "Attendance Mix": "উপস্থিতির মিশ্রণ",
        "Daily rate": "দৈনিক হার",
        "Monthly rate": "মাসিক হার",

        /* ---- Promotion ---- */
        "Bulk Promotion": "বাল্ক প্রমোশন",
        "Target class": "লক্ষ্য শ্রেণী",
        "Target section": "লক্ষ্য শাখা",
        "Current session": "বর্তমান সেশন",
        "Promoted on": "উন্নীত হয়েছে",
        "Promotion Report": "উন্নয়ন রিপোর্ট",

        /* ---- Settings ---- */
        "School Information": "স্কুলের তথ্য",
        "Logo & Branding": "লোগো ও ব্র্যান্ডিং",
        "Academic Preferences": "একাডেমিক পছন্দ",
        "Invoice & Finance": "ইনভয়েস ও আর্থিক",
        "Save School Information": "স্কুলের তথ্য সংরক্ষণ করুন",
        "Update Branding": "ব্র্যান্ডিং আপডেট করুন",
        "Save Academic Preferences": "একাডেমিক পছন্দ সংরক্ষণ করুন",
        "Save Finance Preferences": "আর্থিক পছন্দ সংরক্ষণ করুন",
        "School logo": "স্কুল লোগো",
        "Current Logo": "বর্তমান লোগো",
        "Current Favicon": "বর্তমান ফেভিকন",
        "Favicon": "ফেভিকন",
        "Auto-applied across the system": "সিস্টেম জুড়ে স্বয়ংক্রিয়ভাবে প্রয়োগ হয়",

        /* ---- Reports ---- */
        "Reports Center": "রিপোর্ট সেন্টার",
        "Student Directory": "শিক্ষার্থী নির্দেশিকা",
        "Export CSV": "CSV রপ্তানি",
        "Promotion Report": "উন্নয়ন রিপোর্ট",
        "View report": "রিপোর্ট দেখুন",
        "Open Report": "রিপোর্ট খুলুন",
        "Full Report": "পূর্ণ রিপোর্ট",
        "Full Analytics": "পূর্ণ বিশ্লেষণ",
        "Open Analytics": "বিশ্লেষণ খুলুন",

        /* ---- Status badges ---- */
        "Active": "সক্রিয়",
        "Inactive": "নিষ্ক্রিয়",
        "Admitted": "ভর্তি",
        "Promoted": "উন্নীত",
        "Transferred": "স্থানান্তরিত",
        "Graduated": "স্নাতক",
        "Saved": "সংরক্ষিত",

        /* ---- Misc ---- */
        "Tip": "টিপস",
        "Class teacher": "শ্রেণী শিক্ষক",
        "All classes": "সকল শ্রেণী",
        "All sections": "সকল শাখা",
        "Select class, section & date": "শ্রেণী, শাখা ও তারিখ নির্বাচন করুন",
        "Basic Information": "মৌলিক তথ্য",
        "Change Status": "অবস্থা পরিবর্তন",
        "Record Payment": "পেমেন্ট রেকর্ড",
        "Balanced due": "বকেয় ব্যালেন্স",
        "Pending balance": "বকেয় ব্যালেন্স",
        "Total paid": "মোট পরিশোধিত",
        "Total billed": "মোট বিল",
        "Of billed amount": "বিলের পরিমাণের",
        "Paid on": "পরিশোধিত",
        "Received": "প্রাপ্ত",
        "Paid on": "পরিশোধিত",
        "Payment Method": "পেমেন্ট পদ্ধতি",
        "Billed To": "বিল প্রাপক",

        /* ---- Attendance chips / legend ---- */
        "Present/Late": "উপস্থিত/বিলম্বিত",
        "Not marked": "চিহ্নিত হয়নি",

        /* ---- Empty states ---- */
        "No records yet": "এখনো কোনো রেকর্ড নেই",
        "No students found": "কোনো শিক্ষার্থী পাওয়া যায়নি",
        "No teachers found": "কোনো শিক্ষক পাওয়া যায়নি",
        "No classes found": "কোনো শ্রেণী পাওয়া যায়নি",
        "No subjects found": "কোনো বিষয় পাওয়া যায়নি",
        "No notices yet": "এখনো কোনো বিজ্ঞপ্তি নেই",
        "No events found": "কোনো অনুষ্ঠান পাওয়া যায়নি",
        "No fee invoices yet": "এখনো কোনো ফি ইনভয়েস নেই",
        "No books in the catalog": "ক্যাটালগে কোনো বই নেই",
        "No data yet": "এখনো কোনো তথ্য নেই",
        "Everything looks good": "সবকিছু ঠিক আছে",
        "No recent activity": "সাম্প্রতিক কোনো কার্যক্রম নেই",

        /* ---- Print / PDF page ---- */
        "Generated by SHAFIESTA School Management System": "SHAFIESTA স্কুল ম্যানেজমেন্ট সিস্টেম দ্বারা তৈরি",

        /* ---- Login / Guest ---- */
        "Log in": "লগইন",
        "Register": "নিবন্ধন",
        "Forge": "পাসওয়ার্ড ভুলে গেছেন",
        "Envoyer": "পাঠান",

        /* ---- Buttons ---- */
        "Add": "যোগ করুন",
        "Create": "তৈরি করুন",
        "Update": "আপডেট করুন",
        "Remove": "সরান",
        "Mark All as Read": "সকল পঠিত চিহ্নিত করুন",
        "Mark All Present": "সকলকে উপস্থিত চিহ্নিত করুন",
        "Mark all present first, then tap anyone absent": "প্রথমে সকলকে উপস্থিত চিহ্নিত করুন, তারপর অনুপস্থিত নির্বাচন করুন",

        /* ---- Acceptor page ---- */
        "Show Candidates": "প্রার্থীদের দেখান",
        "Load Students": "শিক্ষার্থীদের লোড করুন",
        "Clear & Re-mark": "পরিষ্কার ও পুনঃচিহ্নিত",

        /* ---- Teachers page ---- */
        "Add Teacher": "শিক্ষক যোগ করুন",
        "Edit Teacher": "শিক্ষক সম্পাদনা",
        "Add Staff Member": "কর্মী যোগ করুন",
        "Edit Staff Member": "কর্মী সম্পাদনা",
        "Back to Profile": "প্রোফাইলে ফিরুন",
        "Back to Teachers": "শিক্ষকদের কাছে ফিরুন",
        "Back to Students": "শিক্ষার্থীদের কাছে ফিরুন",
        "Back to Staff": "কর্মীদের কাছে ফিরুন",

        /* ---- ID Card page ---- */
        "Print Card": "কার্ড প্রিন্ট",
        "Download ID Card (PDF)": "পরিচয়পত্র ডাউনলোড (PDF)",

        /* ---- Exam entry page ---- */
        "All Exams": "সকল পরীক্ষা",
        "Change Exam / Subject": "পরীক্ষা / বিষয় পরিবর্তন",

        /* ---- Promote page ---- */
        "Promote Class": "শ্রেণী উন্নীত করুন",
        "All Students": "সকল শিক্ষার্থী",
        "New Admission": "নতুন ভর্তি",

        /* ---- Attendance history ---- */
        "Browse recorded attendance by date, class & status": "তারিখ, শ্রেণী ও অবস্থা অনুযায়ী উপস্থিতি দেখুন",

        /* ---- Attendance reports ---- */
        "Full monthly matrix for one class": "একটি শ্রেণীর পূর্ণ মাসিক ম্যাট্রিক্স",

        /* ---- Library issues ---- */
        "Issue / Returns": "প্রদান / ফেরত",
        "Issue Book": "বই প্রদান",

        /* ---- Analytics page ---- */
        "Most Absent Students": "বেশি অনুপস্থিত শিক্ষার্থী",
        "Most Punctual Students": "বেশি সময়ানুবর্তী শিক্ষার্থী",
        "Live insights": "তাৎক্ষণিক তথ্য",
        "Whole school": "সমগ্র স্কুল",
        "Threshold in Settings": "সেটিংসে থ্রেশহোল্ড",

        /* ---- Settings sub ---- */
        "Manage your administrator account and security settings": "আপনার অ্যাডমিন অ্যাকাউন্ট ও নিরাপত্তা সেটিংস পরিচালনা করুন",
        "Manage faculty records, assignments and salaries": "শিক্ষকদের রেকর্ড, নির্ধারণ ও বেতন পরিচালনা করুন",
        "Manage administrative and support staff records": "প্রশাসনিক ও সহায়ক কর্মীদের রেকর্ড পরিচালনা করুন",

        /* ---- Misc from views ---- */
        "Divide each class into sections with a class teacher": "প্রতিটি শ্রেণীকে একজন শ্রেণী শিক্ষকসহ শাখায় ভাগ করুন",
        "Add subjects for each class with their marking scheme": "প্রতিটি শ্রেণীর জন্য মার্কিং পদ্ধতিসহ বিষয় যোগ করুন",
        "Add teachers to build the faculty directory": "শিক্ষক নির্দেশিকা তৈরি করতে শিক্ষক যোগ করুন",
        "Add non-teaching staff to the directory.": "নির্দেশিকায় অশিক্ষক কর্মী যোগ করুন।",
        "Add students first or pick another section.": "প্রথমে শিক্ষার্থী যোগ করুন বা অন্য শাখা নির্বাচন করুন।",
        "No sections yet": "এখনো কোনো শাখা নেই",
        "No academic years yet": "এখনো কোনো একাডেমিক বছর নেই",
        "No staff members found": "কোনো কর্মী পাওয়া যায়নি",
        "No students in this section": "এই শাখায় কোনো শিক্ষার্থী নেই",
        "No completed exams yet": "এখনো কোনো পরীক্ষা সম্পন্ন হয়নি",
        "No exams scheduled": "কোনো পরীক্ষা নির্ধারিত হয়নি",
        "No attendance data yet": "এখনো কোনো উপস্থিতির তথ্য নেই",
        "No invoices found": "কোনো ইনভয়েস পাওয়া যায়নি",
        "No documents uploaded yet": "এখনো কোনো ডকুমেন্ট আপলোড হয়নি",
        "No book issues found": "কোনো বই প্রদানের রেকর্ড পাওয়া যায়নি",
        "No books are currently available to lend.": "বর্তমানে ধার দেওয়ার জন্য কোনো বই নেই।",
        "No class assignments yet": "এখনো কোনো শ্রেণী নির্ধারণ হয়নি",
        "No exam results yet": "এখনো কোনো পরীক্ষার ফলাফল নেই",
        "No promotions recorded yet": "এখনো কোনো উন্নয়ন রেকর্ড হয়নি",
        "No promotions yet": "এখনো কোনো উন্নয়ন নেই",
        "No active students in this class & section": "এই শ্রেণী ও শাখায় কোনো সক্রিয় শিক্ষার্থী নেই",
        "No students below the threshold.": "থ্রেশহোল্ডের নিচে কোনো শিক্ষার্থী নেই।",
        "No students match the selected class": "নির্বাচিত শ্রেণীর সাথে কোনো শিক্ষার্থী মেলে না",
        "No students match this filter": "এই ফিল্টারের সাথে কোনো শিক্ষার্থী মেলে না",
        "No promotable students found": "কোনো উন্নীত করার যোগ্য শিক্ষার্থী পাওয়া যায়নি",
        "No recorded activity yet": "এখনো কোনো কার্যক্রম রেকর্ড হয়নি",
        "No urgent items need attention.": "কোনো জরুরি বিষয়ে মনোযোগের প্রয়োজন নেই।",
        "You're all caught up": "আপনি সবকিছু আপডেট আছেন",
        "Everything your office needs, one clean interface": "আপনার অফিসের সকল প্রয়োজনীয়, একটি পরিষ্কার ইন্টারফেস",
        "Run your school": "আপনার স্কুল পরিচালনা করুন",
        "Built for schools": "স্কুলের জন্য তৈরি",
        "Bank-grade password hashing and session security": "ব্যাংক-গ্রেড পাসওয়ার্ড হ্যাশিং ও সেশন নিরাপত্তা",
        "Scheduled exams and results": "নির্ধারিত পরীক্ষা ও ফলাফল",
        "Start a new school session": "একটি নতুন স্কুল সেশন শুরু করুন",
        "Create your first session to get started.": "শুরু করতে আপনার প্রথম সেশন তৈরি করুন।",
        "Jump straight to a student's report": "সরাসরি শিক্ষার্থীর রিপোর্টে যান",
        "Mark attendance to see leaders.": "নেতৃত্ব দেখতে উপস্থিতি নির্ধারণ করুন।",
        "Detailed reports available in the Attendance module.": "উপস্থিতি মডিউলে বিস্তারিত রিপোর্ট পাওয়া যায়।",
        "Schedule your first exam to start entering marks.": "মার্কস প্রবেশ শুরু করতে আপনার প্রথম পরীক্ষা নির্ধারণ করুন।",
        "Issue a book above to get started.": "শুরু করতে উপরে একটি বই প্রদান করুন।",
        "Lend books to students and record returns": "শিক্ষার্থীদের বই ধার দিন ও ফেরত রেকর্ড করুন",
        "Mark all present first, then tap anyone absent": "প্রথমে সকলকে উপস্থিত চিহ্নিত করুন, তারপর অনুপস্থিত নির্বাচন করুন",
        "Exam averages will chart here after marks are entered.": "মার্কস প্রবেশ করার পর পরীক্ষার গড় এখানে চার্টে দেখানো হবে।",
        "Assign classes and subjects when editing this teacher.": "এই শিক্ষককে সম্পাদনা করার সময় শ্রেণী ও বিষয় নির্ধারণ করুন।",
        "Soft-deleted students will appear here.": "সফট-ডিলিটেড শিক্ষার্থীরা এখানে দেখা যাবে।",
        "Every promotion recorded by the system": "সিস্টেমে রেকর্ড করা প্রতিটি উন্নয়ন",
        "No attendance recorded this month": "এই মাসে কোনো উপস্থিতি রেকর্ড হয়নি",
        "No attendance records found": "কোনো উপস্থিতির রেকর্ড পাওয়া যায়নি",
        "In the selected period": "নির্বাচিত সময়কালে",
        "Perfect record in this range.": "এই পরিসীমায় নিখুঁত রেকর্ড।",
        "No absences": "কোনো অনুপস্থিতি নেই",
        "Late arrivals": "বিলম্বিত আগমন",
        "Save Academic Preferences": "একাডেমিক পছন্দ সংরক্ষণ করুন",
        "Save Finance Preferences": "আর্থিক পছন্দ সংরক্ষণ করুন",
        "Save School Information": "স্কুলের তথ্য সংরক্ষণ করুন",
        "Journey starts here": "যাত্রা এখান থেকে শুরু",
        "Create one invoice per active student in a class & section": "একটি শ্রেণী ও শাখায় প্রতিটি সক্রিয় শিক্ষার্থীর জন্য একটি ইনভয়েস তৈরি করুন",
        "Load Students": "শিক্ষার্থীদের লোড করুন",

        /* ---- Book details ---- */
        "Book (available copies)": "বই (উপলব্ধ প্রতিলিপি)",
        "All copies issued": "সকল প্রতিলিপি প্রদত্ত",
        "All good": "সব ভালো",

        /* ---- Admin profile sidebar ---- */
        "Signed in as": "সাইন ইন করেছেন",
        "Member since": "সদস্য হয়েছেন",

        /* ---- Misc ---- */
        "Never": "কখনো না",
        "Manual": "ম্যানুয়াল",
        "Online": "অনলাইন",
        "Offline": "অফলাইন",

        /* ---- Misc options ---- */
        "Leave blank for all classes.": "সকল শ্রেণীর জন্য ফাঁকা রাখুন।",
        "Leave blank for all": "সকল জন্য ফাঁকা রাখুন",
        "No problem.": "কোনো সমস্যা নেই।",
        "All good.": "সব ভালো।",

        /* ---- Classes page empty ---- */
        "Create a new class level": "একটি নতুন শ্রেণী স্তর তৈরি করুন",
        "Add your first class to build the academic structure.": "একাডেমিক কাঠামো তৈরি করতে আপনার প্রথম শ্রেণী যোগ করুন।",
        "Create a new section inside a class": "একটি শ্রেণীর মধ্যে একটি নতুন শাখা তৈরি করুন",
        "Create a new faculty record": "একটি নতুন শিক্ষক রেকর্ড তৈরি করুন",
        "Create a non-teaching staff record": "একটি অশিক্ষক কর্মী রেকর্ড তৈরি করুন",
        "Create announcements that carry the school branding.": "স্কুলের ব্র্যান্ডিং বহন করে এমন ঘোষণা তৈরি করুন।",
        "Add school events to surface them as smart alerts.": "স্কুল অনুষ্ঠান যোগ করে স্মার্ট সতর্কতা হিসেবে দেখান।",
        "Add a new title to the library catalog.": "লাইব্রেরি ক্যাটালগে একটি নতুন শিরোনাম যোগ করুন।",
        "Add an exam session to the calendar.": "ক্যালেন্ডারে একটি পরীক্ষার সেশন যোগ করুন।",
        "Create the first announcement": "প্রথম ঘোষণা তৈরি করুন",
        "Define a subject and its marking scheme": "একটি বিষয় এবং এর মার্কিং পদ্ধতি সংজ্ঞায়িত করুন",
        "Sections & subjects inside": "শাখা ও বিষয়",
        "Invoices managed under": "ইনভয়েস পরিচালিত",
        "Schedule an exam first": "প্রথমে একটি পরীক্ষা নির্ধারণ করুন",

        /* ---- Settings tabs / sub ---- */
        "Academic Year & Attendance": "একাডেমিক বছর ও উপস্থিতি",
        "Academic year": "একাডেমিক বছর",

        /* ---- Student form ---- */
        "Class teacher": "শ্রেণী শিক্ষক",
        "Class (optional)": "শ্রেণী (ঐচ্ছিক)",

        /* ---- Exams page ---- */
        "Change Exam / Subject": "পরীক্ষা / বিষয় পরিবর্তন করুন",

        /* ---- Fee page ---- */
        "Issue Invoice": "ইনভয়েস জারি করুন",
        "All Invoices": "সকল ইনভয়েস",

        /* ---- Dashboard meta ---- */
        "Attendance analytics and financial overview in real time": "তাৎক্ষণিক উপস্থিতি বিশ্লেষণ ও আর্থিক পরিসংখ্যান",
        "This is how you appear across the system and in audit logs.": "আপনি সিস্টেম ও অডিট লগে এভাবে দেখান।",

        /* ---- Admin label ---- */
        "Admin": "অ্যাডমিন",
        "Super Admin": "সুপার অ্যাডমিন",

        /* ---- Misc from sidebar ---- */
        "Password": "পাসওয়ার্ড",

        /* ---- Some short generic ---- */
        "No": "না",
        "Yes": "হ্যাঁ",
        "None": "কোনোটি নয়",
        "Other": "অন্যান্য",
        "Optional": "ঐচ্ছিক",
        "Required": "আবশ্যক",

        /* ---- Quick Status ---- */
        "Quick Status": "দ্রুত অবস্থা",
        "Quick shortcut": "দ্রুত শর্টকাট",

        /* ---- Not assigned ---- */
        "Not assigned": "নির্ধারিত হয়নি",
        "Not marked": "চিহ্নিত হয়নি",

        /* ---- Members / Dates ---- */
        "Days (30)": "দিন (৩০)",

        /* ---- Label additions ---- */
        "All statuses": "সকল অবস্থা",
        "All time": "সকল সময়",

        /* ---- Full Analytics ---- */
        "Daily Attendance Trend": "দৈনিক উপস্থিতির প্রবণতা",

        /* ---- Views meta ---- */
        "This is how you appear across the system and in audit logs.": "আপনি সিস্টেম ও অডিট লগে এভাবে দেখান।",

        /* ---- Missing ones ---- */
        "New Admission": "নতুন ভর্তি",
        "Send": "পাঠান",

        /* ---- Subjects page description ---- */
        "Subjects taught per class with marking schemes": "প্রতি শ্রেণীতে পড়ানো বিষয় ও মার্কিং পদ্ধতি",
        "Schedule a school activity": "একটি স্কুল কার্যক্রম নির্ধারণ করুন",
    };

    // Keep a copy of original English text for each element so we can
    // switch back when locale changes to "en".
    var originalText = {};

    function translateTextNodes(root, toLang) {
        var walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT, null, false);
        var nodes = [];
        while (walker.nextNode()) nodes.push(walker.currentNode);

        nodes.forEach(function (node) {
            var parent = node.parentNode;
            if (!parent) return;
            // Skip script, style, noscript, textarea
            var tag = parent.tagName;
            if (tag === 'SCRIPT' || tag === 'STYLE' || tag === 'NOSCRIPT' || tag === 'TEXTAREA') return;

            var key = node.textContent.trim();
            if (!key || key.length < 2 || key.length > 80) return;

            if (toLang === 'bn') {
                // Save original
                if (!originalText[node.textContent]) {
                    originalText[node.textContent] = true;
                }
                if (D[key]) {
                    // Preserve leading/trailing whitespace
                    var match = node.textContent.match(/^(\s*)(.*?)(\s*)$/);
                    if (match) {
                        node.textContent = match[1] + D[key] + match[3];
                    }
                }
            } else if (toLang === 'en') {
                // Restore — we can't map back perfectly, but we stored originals
                // via the D keys. Reverse lookup:
                var enText = null;
                for (var k in D) {
                    if (D[k] === key) { enText = k; break; }
                }
                if (enText) {
                    var match2 = node.textContent.match(/^(\s*)(.*?)(\s*)$/);
                    if (match2) {
                        node.textContent = match2[1] + enText + match2[3];
                    }
                }
            }
        });
    }

    function translateAttributes(root, toLang) {
        var elements = root.querySelectorAll('[placeholder], [title], [aria-label], [data-original-placeholder]');
        elements.forEach(function (el) {
            var tag = el.tagName;
            if (tag === 'SCRIPT' || tag === 'STYLE' || tag === 'NOSCRIPT') return;

            ['placeholder', 'title', 'aria-label'].forEach(function (attr) {
                var val = el.getAttribute(attr);
                if (!val || val.length < 2 || val.length > 80) return;

                if (toLang === 'bn') {
                    // Save original
                    var saveKey = 'data-original-' + attr;
                    if (!el.getAttribute(saveKey)) {
                        el.setAttribute(saveKey, val);
                    }
                    if (D[val]) {
                        el.setAttribute(attr, D[val]);
                    }
                } else {
                    var saveKey2 = 'data-original-' + attr;
                    var orig = el.getAttribute(saveKey2);
                    if (orig) {
                        el.setAttribute(attr, orig);
                        el.removeAttribute(saveKey2);
                    }
                }
            });
        });
    }

    function translateSelectOptions(root, toLang) {
        var selects = root.querySelectorAll('select');
        selects.forEach(function (sel) {
            Array.from(sel.options).forEach(function (opt) {
                var key = opt.textContent.trim();
                if (!key || key.length < 2 || key.length > 60) return;

                if (toLang === 'bn') {
                    if (!opt.getAttribute('data-original-text')) {
                        opt.setAttribute('data-original-text', opt.textContent);
                    }
                    if (D[key]) {
                        opt.textContent = D[key];
                    }
                } else {
                    var orig = opt.getAttribute('data-original-text');
                    if (orig) {
                        opt.textContent = orig;
                        opt.removeAttribute('data-original-text');
                    }
                }
            });
        });
    }

    // Apply translations to entire document
    window.SF.applyLocale = function (locale) {
        if (locale === 'bn') {
            translateTextNodes(document.body, 'bn');
            translateAttributes(document.body, 'bn');
            translateSelectOptions(document.body, 'bn');
        } else {
            translateTextNodes(document.body, 'en');
            translateAttributes(document.body, 'en');
            translateSelectOptions(document.body, 'en');
        }
    };

    // MutationObserver to handle dynamically added elements (modals, AJAX)
    if (window.MutationObserver) {
        var locale = document.body.getAttribute('data-locale') || 'en';
        var observer = new MutationObserver(function (mutations) {
            var cur = document.body.getAttribute('data-locale') || 'en';
            mutations.forEach(function (m) {
                m.addedNodes.forEach(function (node) {
                    if (node.nodeType === 1) {
                        if (cur === 'bn') {
                            translateTextNodes(node, 'bn');
                            translateAttributes(node, 'bn');
                            translateSelectOptions(node, 'bn');
                        } else {
                            translateTextNodes(node, 'en');
                            translateAttributes(node, 'en');
                            translateSelectOptions(node, 'en');
                        }
                    }
                });
            });
        });
        observer.observe(document.body, { childList: true, subtree: true });
    }
})();
