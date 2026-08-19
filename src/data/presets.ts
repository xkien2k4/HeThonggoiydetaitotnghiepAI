import { StudentProfile } from '../types';

export const PRESET_PROFILES: { label: string; description: string; profile: StudentProfile }[] = [
  {
    label: 'Nguyễn Văn An - Định hướng AI & Big Data',
    description: 'Nhiều điểm mạnh về Python, PyTorch, SQL, GPA 3.4/4.0',
    profile: {
      studentName: 'Nguyễn Văn An',
      major: 'Khoa học dữ liệu & Trí tuệ nhân tạo',
      gpa: 3.42,
      academicStanding: 'Giỏi',
      skills: [
        { name: 'Python', category: 'Ngôn ngữ', level: 'Giỏi' },
        { name: 'PyTorch / TensorFlow', category: 'Framework/Lib', level: 'Khá' },
        { name: 'SQL & PostgreSQL', category: 'Cơ sở dữ liệu', level: 'Giỏi' },
        { name: 'Pandas & Scikit-learn', category: 'Framework/Lib', level: 'Giỏi' },
        { name: 'Git & Docker', category: 'Công cụ/Cloud', level: 'Khá' },
        { name: 'Thuyết trình & Viết báo cáo', category: 'Kỹ năng mềm', level: 'Khá' }
      ],
      interests: ['Trí tuệ nhân tạo (AI)', 'Xử lý hình ảnh (Computer Vision)', 'Y tế & Chăm sóc sức khỏe', 'Hệ thống gợi ý'],
      careerGoal: 'Làm Doanh Nghiệp / Product',
      targetDifficulty: 'Thách thức (Nâng cao CV, sáng tạo)',
      preferredTimeframeMonths: 5,
      additionalNotes: 'Thích làm về mô hình học máy ứng dụng dữ liệu ảnh hoặc y tế, muốn có sản phẩm chạy demo thực tế.',
      courseGrades: [
        { code: 'IT3010', name: 'Nhập môn Học máy (Machine Learning)', credits: 3, grade: 3.8, category: 'Chuyên ngành' },
        { code: 'IT3020', name: 'Xử lý ảnh số & Thị giác máy tính', credits: 3, grade: 3.6, category: 'Chuyên ngành' },
        { code: 'IT2010', name: 'Cấu trúc dữ liệu & Giải thuật', credits: 4, grade: 3.5, category: 'Cơ sở ngành' },
        { code: 'IT2020', name: 'Cơ sở dữ liệu', credits: 3, grade: 3.7, category: 'Cơ sở ngành' }
      ]
    }
  },
  {
    label: 'Trần Thị Mai - Web Fullstack & Cloud',
    description: 'Điểm mạnh React, Node.js, Tailwind, MongoDB, GPA 3.1/4.0',
    profile: {
      studentName: 'Trần Thị Mai',
      major: 'Kỹ thuật Phần mềm',
      gpa: 3.15,
      academicStanding: 'Khá',
      skills: [
        { name: 'JavaScript / TypeScript', category: 'Ngôn ngữ', level: 'Giỏi' },
        { name: 'React.js & Next.js', category: 'Framework/Lib', level: 'Giỏi' },
        { name: 'Node.js / Express', category: 'Framework/Lib', level: 'Khá' },
        { name: 'MongoDB & MySQL', category: 'Cơ sở dữ liệu', level: 'Khá' },
        { name: 'Tailwind CSS', category: 'Framework/Lib', level: 'Chuyên sâu' },
        { name: 'RESTful API & GraphQL', category: 'Công cụ/Cloud', level: 'Khá' }
      ],
      interests: ['Lập trình Web Fullstack', 'Thương mại điện tử', 'Hệ thống Quản lý Doanh nghiệp (ERP/CRM)', 'SaaS Platform'],
      careerGoal: 'Làm Doanh Nghiệp / Product',
      targetDifficulty: 'Cân bằng (Độ khó vừa phải)',
      preferredTimeframeMonths: 4,
      additionalNotes: 'Muốn làm đề tài có giao diện hiện đại, tích hợp AI chatbot hoặc tìm kiếm thông minh, triển khai thực tế được trên Vercel/Cloud.',
      courseGrades: [
        { code: 'SE201', name: 'Phát triển Ứng dụng Web', credits: 3, grade: 3.7, category: 'Đồ án/Thực hành' },
        { code: 'SE202', name: 'Nhập môn Kỹ thuật Phần mềm', credits: 3, grade: 3.3, category: 'Chuyên ngành' },
        { code: 'SE203', name: 'Kiến trúc & Thiết kế Phần mềm', credits: 3, grade: 3.2, category: 'Chuyên ngành' },
        { code: 'CS102', name: 'Cơ sở dữ liệu nâng cao', credits: 3, grade: 3.0, category: 'Cơ sở ngành' }
      ]
    }
  },
  {
    label: 'Lê Hoàng Nam - Mobile App & IoT Smart Home',
    description: 'Thạo Flutter, C++, ESP32, Firebase, GPA 2.9/4.0',
    profile: {
      studentName: 'Lê Hoàng Nam',
      major: 'Hệ thống Thông tin & Mạng Máy tính',
      gpa: 2.95,
      academicStanding: 'Khá',
      skills: [
        { name: 'Dart / Flutter', category: 'Framework/Lib', level: 'Giỏi' },
        { name: 'C / C++', category: 'Ngôn ngữ', level: 'Khá' },
        { name: 'Lập trình Vi điều khiển (ESP32/Arduino)', category: 'Framework/Lib', level: 'Giỏi' },
        { name: 'Firebase & Firestore', category: 'Cơ sở dữ liệu', level: 'Giỏi' },
        { name: 'Giao thức MQTT / HTTP', category: 'Công cụ/Cloud', level: 'Khá' }
      ],
      interests: ['Internet of Things (IoT)', 'Lập trình Di động (Mobile App)', 'Nhà thông minh (Smart Home)', 'Giám sát Nông nghiệp'],
      careerGoal: 'Làm Outsource / Global',
      targetDifficulty: 'An toàn (Đảm bảo tốt nghiệp)',
      preferredTimeframeMonths: 4,
      additionalNotes: 'Cần đề tài có kết hợp giữa phần cứng mạch cảm biến và ứng dụng điện thoại di động dễ thao tác.',
      courseGrades: [
        { code: 'IS301', name: 'Lập trình Di động', credits: 3, grade: 3.6, category: 'Đồ án/Thực hành' },
        { code: 'IS302', name: 'Mạng Cảm biến Không dây & IoT', credits: 3, grade: 3.4, category: 'Chuyên ngành' },
        { code: 'CS101', name: 'Mạng máy tính', credits: 3, grade: 3.1, category: 'Cơ sở ngành' }
      ]
    }
  }
];
