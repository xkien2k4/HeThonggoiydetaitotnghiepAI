export type SkillLevel = 'Cơ bản' | 'Khá' | 'Giỏi' | 'Chuyên sâu';

export interface StudentSkill {
  name: string;
  category: 'Ngôn ngữ' | 'Framework/Lib' | 'Cơ sở dữ liệu' | 'Công cụ/Cloud' | 'Kỹ năng mềm';
  level: SkillLevel;
}

export interface CourseGrade {
  code: string;
  name: string;
  credits: number;
  grade: number; // Thang 4 hoặc thang 10
  category: 'Cơ sở ngành' | 'Chuyên ngành' | 'Đồ án/Thực hành' | 'Toán/Lý thuyết';
}

export interface StudentProfile {
  studentName: string;
  major: string; // Khoa CNTT, Khoa Học Dữ Liệu, An Toàn Thông Tin, Điện Tử Viễn Thông...
  gpa: number; // Thang điểm 4.0
  academicStanding: 'Xuất sắc' | 'Giỏi' | 'Khá' | 'Trung bình khá' | 'Trung bình';
  skills: StudentSkill[];
  interests: string[]; // ví dụ: ['Trí tuệ nhân tạo', 'Xử lý hình ảnh', 'Thương mại điện tử']
  careerGoal: 'Làm Doanh Nghiệp / Product' | 'Làm Outsource / Global' | 'Khởi Nghiệp / Startup' | 'Nghiên Cứu / Du Học';
  targetDifficulty: 'An toàn (Đảm bảo tốt nghiệp)' | 'Cân bằng (Độ khó vừa phải)' | 'Thách thức (Nâng cao CV, sáng tạo)';
  preferredTimeframeMonths: number;
  additionalNotes?: string;
  courseGrades: CourseGrade[];
}

export interface RecommendedTopic {
  id: string;
  title: string;
  englishTitle: string;
  category: string;
  suitabilityScore: number; // 0 - 100
  difficulty: 'Vừa sức' | 'Khá' | 'Thách thức';
  reasoning: string;
  problemStatement: string;
  mainFeatures: string[];
  recommendedTechStack: {
    frontend?: string[];
    backend?: string[];
    aiModel?: string[];
    database?: string[];
    devopsOrHardware?: string[];
  };
  estimatedMonths: number;
  potentialRisks: string[];
  datasetsOrResources: string[];
  careerImpact: string;
  suggestedMentorProfile: string;
  thesisOutline?: {
    chapter1: string;
    chapter2: string;
    chapter3: string;
    chapter4: string;
    chapter5: string;
  };
  defenseQuestions?: string[];
  matchScoreBreakdown?: {
    skillsMatchScore: number;
    academicMatchScore: number;
    interestMatchScore: number;
    careerMatchScore: number;
    techStackMatchScore: number;
    difficultyFitScore: number;
  };
  completionProbability?: number;
}

export interface LecturerProject {
  id: string;
  name: string;
  category: string;
  difficulty: 'Vừa sức' | 'Khá' | 'Thách thức';
  maxStudents: number;
  approvedStudents: number;
  pendingCount: number;
  lecturerName: string;
  lecturerEmail: string;
  description: string;
  requiredSkills: string[];
  recommendedTech: string[];
  status: 'open' | 'closed';
}

export interface StudentRegistration {
  id: string;
  studentName: string;
  studentCode: string;
  studentEmail: string;
  gpa: number;
  projectId: string;
  projectName: string;
  lecturerName: string;
  matchingScore: number;
  registeredAt: string;
  status: 'pending' | 'approved' | 'rejected';
  rejectionReason?: string;
}

export interface ProjectChangeRequest {
  id: string;
  studentName: string;
  studentCode: string;
  studentEmail: string;
  currentProjectId: string;
  currentProjectName: string;
  requestedProjectId: string;
  requestedProjectName: string;
  reason: string;
  requestedAt: string;
  status: 'pending' | 'approved' | 'rejected';
  reviewNote?: string;
}

export interface SystemUser {
  id: string;
  name: string;
  email: string;
  role: 'student' | 'lecturer' | 'admin';
  code: string;
  department: string;
  status: 'active' | 'locked';
  createdAt: string;
}

export interface AIAnalysisResult {
  overallAssessment: {
    strengths: string[];
    areasToImprove: string[];
    readinessRating: 'Rất cao' | 'Khá' | 'Cần chuẩn bị thêm';
    summaryAdvice: string;
  };
  topics: RecommendedTopic[];
}

export interface ChatMessage {
  id: string;
  sender: 'user' | 'ai';
  text: string;
  timestamp: string;
}
