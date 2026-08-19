<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Student;
use App\Models\Lecturer;
use App\Models\Subject;
use App\Models\Skill;
use App\Models\Technology;
use App\Models\Interest;
use App\Models\CareerGoal;
use App\Models\Project;
use App\Models\Registration;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Admins
        $admin1 = User::create([
            'name' => 'System Admin (Main)',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $admin2 = User::create([
            'name' => 'Quản Trị Viên Hệ Thống',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // 2. Create Lecturers
        $lecturerUser1 = User::create([
            'name' => 'TS. Nguyễn Văn Hùng',
            'email' => 'lecturer@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'lecturer',
            'is_active' => true,
        ]);

        $lecturerUser2 = User::create([
            'name' => 'PGS.TS. Trần Thị Minh',
            'email' => 'lecturer@example.com',
            'password' => Hash::make('password'),
            'role' => 'lecturer',
            'is_active' => true,
        ]);

        $lecturerUser3 = User::create([
            'name' => 'PGS.TS. Trần Thị Minh (Demo)',
            'email' => 'lecture@example.com',
            'password' => Hash::make('password'),
            'role' => 'lecturer',
            'is_active' => true,
        ]);

        $lecturerUser4 = User::create([
            'name' => 'ThS. Lê Hoàng Nam',
            'email' => 'lecturer4@example.com',
            'password' => Hash::make('password'),
            'role' => 'lecturer',
            'is_active' => true,
        ]);

        $lecturerUser5 = User::create([
            'name' => 'TS. Phạm Anh Tuấn',
            'email' => 'lecturer5@example.com',
            'password' => Hash::make('password'),
            'role' => 'lecturer',
            'is_active' => true,
        ]);

        $lecturers = [
            Lecturer::create([
                'user_id' => $lecturerUser1->id,
                'lecturer_code' => 'GV001',
                'department' => 'Khoa Công nghệ thông tin',
                'academic_rank' => 'Tiến sĩ',
                'research_interests' => 'Trí tuệ nhân tạo, Thị giác máy tính, Xử lý ngôn ngữ tự nhiên',
            ]),
            Lecturer::create([
                'user_id' => $lecturerUser2->id,
                'lecturer_code' => 'GV002',
                'department' => 'Khoa Khoa học Máy tính',
                'academic_rank' => 'Phó Giáo sư',
                'research_interests' => 'Xử lý ngôn ngữ tự nhiên, Khai phá dữ liệu',
            ]),
            Lecturer::create([
                'user_id' => $lecturerUser3->id,
                'lecturer_code' => 'GV003',
                'department' => 'Khoa Kỹ thuật Phần mềm',
                'academic_rank' => 'Phó Giáo sư',
                'research_interests' => 'Lập trình Web, Kiến trúc Phần mềm',
            ]),
            Lecturer::create([
                'user_id' => $lecturerUser4->id,
                'lecturer_code' => 'GV004',
                'department' => 'Khoa Hệ thống Thông tin',
                'academic_rank' => 'Thạc sĩ',
                'research_interests' => 'Điện toán Đám mây, IoT',
            ]),
            Lecturer::create([
                'user_id' => $lecturerUser5->id,
                'lecturer_code' => 'GV005',
                'department' => 'Khoa An toàn Thông tin',
                'academic_rank' => 'Tiến sĩ',
                'research_interests' => 'Bảo mật Web, Blockchain',
            ]),
        ];

        // 3. Create Career Goals
        $careers = [
            ['name' => 'AI Engineer', 'description' => 'Kỹ sư phát triển mô hình Trí tuệ nhân tạo & Học máy'],
            ['name' => 'Data Scientist', 'description' => 'Chuyên gia Phân tích & Khai phá dữ liệu lớn'],
            ['name' => 'Fullstack Web Developer', 'description' => 'Lập trình viên Web toàn diện Frontend & Backend'],
            ['name' => 'Mobile Developer', 'description' => 'Lập trình viên ứng dụng di động iOS/Android'],
            ['name' => 'IoT Engineer', 'description' => 'Kỹ sư hệ thống Nhúng và Internet vạn vật'],
            ['name' => 'DevOps Engineer', 'description' => 'Kỹ sư triển khai và vận hành hạ tầng đám mây'],
        ];
        $careerModels = [];
        foreach ($careers as $c) {
            $careerModels[] = CareerGoal::create($c);
        }

        // 4. Create Subjects
        $subjectsData = [
            ['code' => 'IT101', 'name' => 'Lập trình C/C++', 'description' => 'Cơ sở lập trình'],
            ['code' => 'IT102', 'name' => 'Cấu trúc dữ liệu & Giải thuật', 'description' => 'Giải thuật nâng cao'],
            ['code' => 'IT201', 'name' => 'Cơ sở dữ liệu', 'description' => 'SQL & Thiết kế DB'],
            ['code' => 'IT202', 'name' => 'Lập trình Web', 'description' => 'HTML/CSS/JS/PHP'],
            ['code' => 'IT301', 'name' => 'Trí tuệ nhân tạo', 'description' => 'AI cơ bản & thuật toán tìm kiếm'],
            ['code' => 'IT302', 'name' => 'Học máy (Machine Learning)', 'description' => 'Mô hình học có giám sát/không giám sát'],
            ['code' => 'IT303', 'name' => 'Xử lý ảnh số (Computer Vision)', 'description' => 'OpenCV & Nhận dạng hình ảnh'],
            ['code' => 'IT304', 'name' => 'Xử lý ngôn ngữ tự nhiên (NLP)', 'description' => 'Transformer & LLMs'],
            ['code' => 'IT305', 'name' => 'Lập trình di động', 'description' => 'Flutter/React Native/Android'],
            ['code' => 'IT306', 'name' => 'Phân tích & Thiết kế Hệ thống', 'description' => 'UML & Kiến trúc phần mềm'],
            ['code' => 'IT307', 'name' => 'Công nghệ phần mềm', 'description' => 'Quy trình Agile/Scrum'],
            ['code' => 'IT308', 'name' => 'Mạng máy tính & An toàn thông tin', 'description' => 'Network Protocols & Security'],
            ['code' => 'IT309', 'name' => 'Hệ thống nhúng & IoT', 'description' => 'Microcontrollers & Sensors'],
            ['code' => 'IT310', 'name' => 'Khai phá dữ liệu (Data Mining)', 'description' => 'Big Data & Analytics'],
            ['code' => 'IT311', 'name' => 'Điện toán đám mây (Cloud Computing)', 'description' => 'Docker, K8s, AWS, GCP'],
        ];
        $subjectModels = [];
        foreach ($subjectsData as $s) {
            $subjectModels[] = Subject::create($s);
        }

        // 5. Create Skills
        $skillsData = [
            'Python', 'OpenCV', 'PyTorch', 'TensorFlow', 'Deep Learning',
            'PHP', 'Laravel', 'JavaScript', 'TypeScript', 'React.js',
            'Vue.js', 'Node.js', 'SQL', 'MongoDB', 'Flutter',
            'Docker', 'Git', 'YOLO', 'Rest API', 'IoT Sensors'
        ];
        $skillModels = [];
        foreach ($skillsData as $sk) {
            $skillModels[$sk] = Skill::create(['name' => $sk, 'description' => 'Kỹ năng ' . $sk]);
        }

        // 6. Create Technologies
        $techsData = [
            'Python 3.11', 'OpenCV 4', 'YOLOv8', 'PyTorch', 'FastAPI',
            'PHP 8.2', 'Laravel 11', 'MySQL 8', 'React 18', 'Tailwind CSS',
            'Flutter', 'Firebase', 'Docker', 'Raspberry Pi', 'ESP32'
        ];
        $techModels = [];
        foreach ($techsData as $t) {
            $techModels[$t] = Technology::create(['name' => $t, 'description' => 'Công nghệ ' . $t]);
        }

        // 7. Create Interests
        $interestsData = [
            'AI & Machine Learning', 'Computer Vision & Xử lý ảnh', 'Chatbot & NLP',
            'Hệ thống Web Thương mại điện tử', 'Ứng dụng Quản lý Sinh viên', 'Mobile App',
            'IoT & Nhà thông minh', 'Điểm danh tự động', 'Game 2D/3D', 'An toàn thông tin'
        ];
        $interestModels = [];
        foreach ($interestsData as $i) {
            $interestModels[$i] = Interest::create(['name' => $i]);
        }

        // 8. Create 15 Students
        $students = [];
        for ($i = 1; $i <= 15; $i++) {
            $email = ($i === 1) ? 'student@example.com' : "student{$i}@gmail.com";
            $u = User::create([
                'name' => ($i === 1) ? 'Sinh Viên Demo (Nguyễn Văn A)' : "Sinh viên Nguyễn Văn {$i}",
                'email' => $email,
                'password' => Hash::make('password'),
                'role' => 'student',
                'is_active' => true,
            ]);

            $st = Student::create([
                'user_id' => $u->id,
                'student_code' => "SV2024" . str_pad($i, 3, '0', STR_PAD_LEFT),
                'major' => $i % 2 == 0 ? 'Khoa học dữ liệu & AI' : 'Kỹ thuật Phần mềm',
                'gpa' => 3.0 + ($i * 0.06),
                'preferred_difficulty' => $i % 3 == 0 ? 'hard' : ($i % 2 == 0 ? 'medium' : 'easy'),
                'career_goal_id' => $careerModels[($i - 1) % count($careerModels)]->id,
            ]);

            $students[] = $st;

            // Attach skills, subjects, interests, technologies
            $st->skills()->attach($skillModels['Python']->id, ['level' => 3]);
            $st->skills()->attach($skillModels['SQL']->id, ['level' => 3]);
            $st->skills()->attach($skillModels['Laravel']->id, ['level' => 2]);
            $st->subjects()->attach($subjectModels[0]->id, ['score' => 8.5]);
            $st->subjects()->attach($subjectModels[2]->id, ['score' => 8.0]);
            $st->interests()->attach($interestModels['AI & Machine Learning']->id);
            $st->technologies()->attach($techModels['Python 3.11']->id);
        }

        // 9. Create 20 Projects with strict max_students = 1 and realistic statuses
        $projectsData = [
            [
                'code' => 'DT001',
                'name' => 'Hệ thống nhận diện khuôn mặt và cảnh báo an ninh bằng AI',
                'category' => 'Trí tuệ nhân tạo',
                'difficulty' => 'medium',
                'status' => 'active',
                'student_id' => null,
                'description' => 'Xây dựng hệ thống giám sát an ninh tòa nhà tự động nhận diện khuôn mặt người lạ và đưa ra cảnh báo thời gian thực.',
                'req_skills' => ['Python', 'OpenCV', 'Deep Learning'],
                'techs' => ['Python 3.11', 'OpenCV 4', 'PyTorch', 'FastAPI'],
            ],
            [
                'code' => 'DT002',
                'name' => 'Nhận diện biển số xe tự động phục vụ bãi đỗ xe thông minh',
                'category' => 'Trí tuệ nhân tạo',
                'difficulty' => 'medium',
                'status' => 'active',
                'student_id' => null,
                'description' => 'Ứng dụng mô hình YOLOv8 phát hiện vị trí biển số xe và CRNN đọc ký tự biển số tự động cho bãi đỗ xe thông minh.',
                'req_skills' => ['Python', 'OpenCV', 'YOLO'],
                'techs' => ['Python 3.11', 'OpenCV 4', 'YOLOv8', 'MySQL 8'],
            ],
            [
                'code' => 'DT003',
                'name' => 'Chatbot tư vấn học tập và quy chế đào tạo sinh viên bằng AI',
                'category' => 'Trí tuệ nhân tạo',
                'difficulty' => 'medium',
                'status' => 'active',
                'student_id' => null,
                'description' => 'Xây dựng Chatbot hỗ trợ giải đáp thắc mắc quy chế đào tạo, đăng ký môn học và lịch thi tự động dựa trên RAG & LLM.',
                'req_skills' => ['Python', 'Rest API'],
                'techs' => ['Python 3.11', 'FastAPI', 'React 18'],
            ],
            [
                'code' => 'DT004',
                'name' => 'Hệ thống điểm danh sinh viên tự động bằng AI qua camera lớp học',
                'category' => 'Trí tuệ nhân tạo',
                'difficulty' => 'hard',
                'status' => 'assigned',
                'student_id' => $students[1]->id, // Assigned to Student 2
                'description' => 'Điểm danh tự động hàng loạt sinh viên trong lớp học thông qua khung hình camera và đồng bộ dữ liệu vào portal.',
                'req_skills' => ['Python', 'OpenCV', 'Deep Learning', 'SQL'],
                'techs' => ['Python 3.11', 'OpenCV 4', 'Laravel 11', 'MySQL 8'],
            ],
            [
                'code' => 'DT005',
                'name' => 'Website quản lý thư viện và mượn trả sách trực tuyến',
                'category' => 'Web Fullstack',
                'difficulty' => 'easy',
                'status' => 'active',
                'student_id' => null,
                'description' => 'Phát triển hệ thống tra cứu sách, quản lý phiếu mượn trả, tính tiền phạt quá hạn và thống kê bạn đọc.',
                'req_skills' => ['PHP', 'Laravel', 'SQL', 'JavaScript'],
                'techs' => ['PHP 8.2', 'Laravel 11', 'MySQL 8', 'Tailwind CSS'],
            ],
            [
                'code' => 'DT006',
                'name' => 'Website sàn thương mại điện tử tích hợp thanh toán online',
                'category' => 'Web Fullstack',
                'difficulty' => 'medium',
                'status' => 'pending',
                'student_id' => null,
                'description' => 'Website bán hàng thời trang/điện máy tích hợp giỏ hàng, đặt hàng, mã giảm giá và cổng thanh toán VNPay/Momo.',
                'req_skills' => ['PHP', 'Laravel', 'JavaScript', 'SQL'],
                'techs' => ['PHP 8.2', 'Laravel 11', 'MySQL 8', 'React 18'],
            ],
            [
                'code' => 'DT007',
                'name' => 'Ứng dụng di động quản lý kết quả học tập và rèn luyện sinh viên',
                'category' => 'Mobile App',
                'difficulty' => 'easy',
                'status' => 'active',
                'student_id' => null,
                'description' => 'Ứng dụng Flutter giúp sinh viên tra cứu thời khóa biểu, điểm số tích lũy GPA, nhận thông báo từ khoa.',
                'req_skills' => ['Flutter', 'Rest API'],
                'techs' => ['Flutter', 'Firebase', 'PHP 8.2'],
            ],
            [
                'code' => 'DT008',
                'name' => 'Ứng dụng đặt lịch khám bệnh và tư vấn sức khỏe từ xa',
                'category' => 'Mobile App',
                'difficulty' => 'medium',
                'status' => 'active',
                'student_id' => null,
                'description' => 'Mobile App cho phép bệnh nhân chọn bác sĩ, đặt khung giờ khám trực tuyến và theo dõi hồ sơ bệnh án.',
                'req_skills' => ['Flutter', 'Rest API', 'SQL'],
                'techs' => ['Flutter', 'Laravel 11', 'MySQL 8'],
            ],
            [
                'code' => 'DT009',
                'name' => 'Hệ thống quản lý và đăng ký phòng học thông minh',
                'category' => 'Web Fullstack',
                'difficulty' => 'easy',
                'status' => 'cancelled',
                'student_id' => null,
                'description' => 'Quản lý lịch sử dụng phòng máy, phòng họp, đăng ký mượn thiết bị trình chiếu của giảng viên và sinh viên.',
                'req_skills' => ['PHP', 'Laravel', 'SQL'],
                'techs' => ['PHP 8.2', 'Laravel 11', 'MySQL 8'],
            ],
            [
                'code' => 'DT010',
                'name' => 'Ứng dụng Mobile quản lý công việc và thời gian cá nhân (Task Tracker)',
                'category' => 'Mobile App',
                'difficulty' => 'easy',
                'status' => 'active',
                'student_id' => null,
                'description' => 'Quản lý danh sách công việc, nhắc nhở tiến độ theo phương pháp Pomodoro và báo cáo năng suất hàng tuần.',
                'req_skills' => ['Flutter'],
                'techs' => ['Flutter', 'Firebase'],
            ],
        ];

        foreach ($projectsData as $idx => $pData) {
            $p = Project::create([
                'lecturer_id' => $lecturers[$idx % count($lecturers)]->id,
                'student_id' => $pData['student_id'],
                'code' => $pData['code'],
                'name' => $pData['name'],
                'category' => $pData['category'],
                'difficulty' => $pData['difficulty'],
                'description' => $pData['description'],
                'status' => $pData['status'],
                'max_students' => 1,
            ]);

            foreach ($pData['req_skills'] as $sName) {
                if (isset($skillModels[$sName])) {
                    $p->requiredSkills()->attach($skillModels[$sName]->id, ['required_level' => 2]);
                }
            }

            foreach ($pData['techs'] as $tName) {
                if (isset($techModels[$tName])) {
                    $p->technologies()->attach($techModels[$tName]->id);
                }
            }

            $p->careerFields()->attach($careerModels[0]->id);

            // Seed registrations matching test cases
            if ($pData['code'] === 'DT004') { // Assigned to Student 2
                Registration::create([
                    'student_id' => $students[1]->id,
                    'project_id' => $p->id,
                    'status' => 'approved',
                    'note' => 'Đã duyệt phân công chính thức.',
                    'registered_at' => now()->subDays(5),
                    'applied_at' => now()->subDays(5),
                    'reviewed_at' => now()->subDays(2),
                    'approved_at' => now()->subDays(2),
                ]);
            } elseif ($pData['code'] === 'DT006') { // Pending for Student 3
                Registration::create([
                    'student_id' => $students[2]->id,
                    'project_id' => $p->id,
                    'status' => 'pending',
                    'note' => 'Đăng ký qua hệ thống gợi ý AI.',
                    'registered_at' => now()->subDays(1),
                    'applied_at' => now()->subDays(1),
                ]);
            }
        }
    }
}
