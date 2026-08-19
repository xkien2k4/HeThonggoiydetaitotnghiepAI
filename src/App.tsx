import React, { useState } from 'react';
import { Header } from './components/Header';
import { LoginScreen } from './components/LoginScreen';
import { ProfileForm } from './components/ProfileForm';
import { AssessmentBanner } from './components/AssessmentBanner';
import { TopicCard } from './components/TopicCard';
import { TopicDetailModal } from './components/TopicDetailModal';
import { CompareModal } from './components/CompareModal';
import { SavedTopicsDrawer } from './components/SavedTopicsDrawer';
import { LecturerDashboard } from './components/LecturerDashboard';
import { AdminDashboard } from './components/AdminDashboard';
import { LaravelCodeViewerModal } from './components/LaravelCodeViewerModal';
import { PRESET_PROFILES } from './data/presets';
import { 
  INITIAL_PROJECTS, 
  INITIAL_REGISTRATIONS, 
  INITIAL_CHANGE_REQUESTS, 
  INITIAL_SYSTEM_USERS 
} from './data/initialData';
import { 
  StudentProfile, 
  AIAnalysisResult, 
  RecommendedTopic, 
  LecturerProject, 
  StudentRegistration, 
  ProjectChangeRequest, 
  SystemUser 
} from './types';
import { 
  Sparkles, 
  SlidersHorizontal, 
  Scale, 
  RefreshCw, 
  AlertCircle, 
  Check, 
  Search, 
  ArrowRightLeft,
  GraduationCap,
  Users,
  Shield,
  FileCheck2
} from 'lucide-react';

export default function App() {
  // Current logged in user (null by default to open on Login Screen)
  const [currentUser, setCurrentUser] = useState<{
    email: string;
    name: string;
    role: 'student' | 'lecturer' | 'admin';
    code?: string;
  } | null>(null);

  // Shared System State
  const [projects, setProjects] = useState<LecturerProject[]>(INITIAL_PROJECTS);
  const [registrations, setRegistrations] = useState<StudentRegistration[]>(INITIAL_REGISTRATIONS);
  const [changeRequests, setChangeRequests] = useState<ProjectChangeRequest[]>(INITIAL_CHANGE_REQUESTS);
  const [systemUsers, setSystemUsers] = useState<SystemUser[]>(INITIAL_SYSTEM_USERS);

  // Laravel Code Viewer Modal State
  const [isCodeViewerOpen, setIsCodeViewerOpen] = useState<boolean>(false);

  // Student Profile state (Default to Preset 1: Nguyen Van An)
  const [profile, setProfile] = useState<StudentProfile>(PRESET_PROFILES[0].profile);

  // AI Recommendation State
  const [isLoading, setIsLoading] = useState<boolean>(false);
  const [analysisResult, setAnalysisResult] = useState<AIAnalysisResult | null>(null);
  const [errorMsg, setErrorMsg] = useState<string | null>(null);
  const [successToast, setSuccessToast] = useState<string | null>(null);

  // View state for Student (form vs results)
  const [activeView, setActiveView] = useState<'form' | 'results'>('form');

  // Filter and Sort states
  const [categoryFilter, setCategoryFilter] = useState<string>('All');
  const [difficultyFilter, setDifficultyFilter] = useState<string>('All');
  const [searchQuery, setSearchQuery] = useState<string>('');

  // Selected Detail Modal Topic
  const [detailTopic, setDetailTopic] = useState<RecommendedTopic | null>(null);

  // Saved Topics list
  const [savedTopics, setSavedTopics] = useState<RecommendedTopic[]>([]);

  // Compared Topics list (up to 3)
  const [comparedTopics, setComparedTopics] = useState<RecommendedTopic[]>([]);
  const [isCompareOpen, setIsCompareOpen] = useState<boolean>(false);

  // Saved Drawer state
  const [isSavedDrawerOpen, setIsSavedDrawerOpen] = useState<boolean>(false);

  // Change Request Modal for Student
  const [isStudentChangeModalOpen, setIsStudentChangeModalOpen] = useState(false);
  const [changeReasonInput, setChangeReasonInput] = useState('');
  const [selectedTargetProject, setSelectedTargetProject] = useState(projects[0]?.id || '');

  const showNotification = (msg: string) => {
    setSuccessToast(msg);
    setTimeout(() => setSuccessToast(null), 4000);
  };

  // Generate AI Recommendations
  const handleGenerateRecommendations = async (submittedProfile: StudentProfile) => {
    setIsLoading(true);
    setErrorMsg(null);
    setProfile(submittedProfile);

    try {
      const response = await fetch('/api/recommend-topics', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(submittedProfile),
      });

      if (!response.ok) {
        const errData = await response.json();
        throw new Error(errData.error || 'Có lỗi khi kết nối tới máy chủ AI.');
      }

      const data: AIAnalysisResult = await response.json();
      setAnalysisResult(data);
      setActiveView('results');
    } catch (err: any) {
      console.error('API call error:', err);
      setErrorMsg(err.message || 'Không thể tạo gợi ý đề tài. Vui lòng kiểm tra lại kết nối.');
    } finally {
      setIsLoading(false);
    }
  };

  // Student Registers a Topic directly from AI Cards / Detail Modal
  const handleStudentRegisterTopic = (topic: RecommendedTopic) => {
    const studentEmail = currentUser?.email || 'student@example.com';
    const studentName = currentUser?.name || profile.studentName;

    // Check if student already registered
    const existing = registrations.find(r => r.studentEmail === studentEmail);
    if (existing) {
      if (existing.status === 'approved') {
        showNotification(`Bạn đã được duyệt đề tài "${existing.projectName}". Hãy dùng chức năng "Xin Đổi Đề Tài" nếu muốn chuyển.`);
        return;
      } else if (existing.status === 'pending') {
        showNotification(`Bạn đang có một đơn đăng ký đề tài đang chờ duyệt.`);
        return;
      }
    }

    // Create a new registration
    const lecturer = topic.suggestedMentorProfile || 'PGS.TS. Trần Thị Minh';
    const newReg: StudentRegistration = {
      id: `reg-${Date.now()}`,
      projectId: topic.id,
      projectName: topic.title,
      studentName: studentName,
      studentCode: (currentUser && currentUser.code) || 'SV2025001',
      studentEmail: studentEmail,
      gpa: profile.gpa,
      lecturerName: lecturer,
      matchingScore: topic.suitabilityScore,
      registeredAt: new Date().toLocaleDateString('vi-VN'),
      status: 'pending',
    };

    setRegistrations(prev => [newReg, ...prev]);
    showNotification(`Đã gửi đơn đăng ký đề tài "${topic.title}" tới ${lecturer}!`);
  };

  // Student Submits a Change Request
  const handleSubmitStudentChangeRequest = (e: React.FormEvent) => {
    e.preventDefault();
    const studentEmail = currentUser?.email || 'student@dhhp.edu.vn';
    const currentReg = registrations.find(r => r.studentEmail === studentEmail && r.status === 'approved');

    if (!currentReg) {
      alert('Chỉ có thể xin đổi khi bạn đã có đề tài được duyệt chính thức.');
      return;
    }

    const targetProject = projects.find(p => p.id === selectedTargetProject);
    if (!targetProject) {
      alert('Vui lòng chọn đề tài đích hợp lệ.');
      return;
    }

    const newReq: ProjectChangeRequest = {
      id: `req-${Date.now()}`,
      studentName: currentReg.studentName,
      studentCode: currentReg.studentCode,
      studentEmail: currentReg.studentEmail,
      currentProjectId: currentReg.projectId,
      currentProjectName: currentReg.projectName,
      requestedProjectId: targetProject.id,
      requestedProjectName: targetProject.name,
      reason: changeReasonInput.trim() || 'Nguyện vọng thay đổi định hướng nghiên cứu.',
      requestedAt: new Date().toLocaleDateString('vi-VN'),
      status: 'pending',
    };

    setChangeRequests(prev => [newReq, ...prev]);
    setIsStudentChangeModalOpen(false);
    setChangeReasonInput('');
    showNotification(`Đã gửi đơn xin đổi sang đề tài "${targetProject.name}" thành công!`);
  };

  // Lecturer Handlers
  const handleAddProject = (newProj: LecturerProject) => {
    setProjects(prev => [newProj, ...prev]);
    showNotification(`Đã thêm mới đề tài "${newProj.name}" thành công!`);
  };

  const handleUpdateProject = (updated: LecturerProject) => {
    setProjects(prev => prev.map(p => p.id === updated.id ? updated : p));
    showNotification(`Đã cập nhật đề tài "${updated.name}"!`);
  };

  const handleDeleteProject = (id: string) => {
    setProjects(prev => prev.filter(p => p.id !== id));
    showNotification('Đã xóa đề tài thành công.');
  };

  const handleReviewRegistration = (regId: string, status: 'approved' | 'rejected', feedback?: string) => {
    setRegistrations(prev => prev.map(r => {
      if (r.id === regId) {
        return {
          ...r,
          status,
          rejectionReason: status === 'rejected' ? (feedback || 'Không phù hợp với chỉ tiêu đợt này') : undefined
        };
      }
      return r;
    }));

    // Update approved student count if approved
    if (status === 'approved') {
      const reg = registrations.find(r => r.id === regId);
      if (reg) {
        setProjects(prev => prev.map(p => {
          if (p.id === reg.projectId) {
            return { ...p, approvedStudents: Math.min(p.maxStudents, p.approvedStudents + 1) };
          }
          return p;
        }));
      }
    }

    showNotification(status === 'approved' ? 'Đã phê duyệt đề tài cho sinh viên!' : 'Đã từ chối đơn đăng ký.');
  };

  const handleReviewChangeRequest = (reqId: string, status: 'approved' | 'rejected') => {
    const req = changeRequests.find(r => r.id === reqId);
    if (!req) return;

    setChangeRequests(prev => prev.map(r => r.id === reqId ? { ...r, status } : r));

    if (status === 'approved') {
      // 1. Reduce count of old project
      setProjects(prev => prev.map(p => {
        if (p.id === req.currentProjectId) {
          return { ...p, approvedStudents: Math.max(0, p.approvedStudents - 1) };
        }
        if (p.id === req.targetProjectId) {
          return { ...p, approvedStudents: Math.min(p.maxStudents, p.approvedStudents + 1) };
        }
        return p;
      }));

      // 2. Update student registration record
      const targetProj = projects.find(p => p.id === req.targetProjectId);
      setRegistrations(prev => prev.map(r => {
        if (r.studentEmail === req.studentEmail && r.status === 'approved') {
          return {
            ...r,
            projectId: req.targetProjectId,
            projectName: req.targetProjectName,
            lecturerName: targetProj?.lecturerName || r.lecturerName,
          };
        }
        return r;
      }));

      showNotification(`Đã chấp thuận đổi đề tài cho sinh viên ${req.studentName}!`);
    } else {
      showNotification(`Đã từ chối đơn xin đổi đề tài của ${req.studentName}.`);
    }
  };

  // Admin Handlers
  const handleAddUser = (user: Omit<SystemUser, 'id' | 'createdAt'>) => {
    const newUser: SystemUser = {
      ...user,
      id: `USR-${Date.now().toString().slice(-4)}`,
      createdAt: new Date().toLocaleDateString('vi-VN'),
    };
    setSystemUsers(prev => [newUser, ...prev]);
    showNotification(`Đã cấp tài khoản cho ${newUser.name}!`);
  };

  const handleToggleUserStatus = (userId: string) => {
    setSystemUsers(prev => prev.map(u => {
      if (u.id === userId) {
        const nextStatus = u.status === 'active' ? 'inactive' : 'active';
        return { ...u, status: nextStatus };
      }
      return u;
    }));
    showNotification('Đã thay đổi trạng thái tài khoản.');
  };

  const handleDeleteUser = (userId: string) => {
    setSystemUsers(prev => prev.filter(u => u.id !== userId));
    showNotification('Đã xóa người dùng khỏi hệ thống.');
  };

  const handleResetAllData = () => {
    setProjects(INITIAL_PROJECTS);
    setRegistrations(INITIAL_REGISTRATIONS);
    setChangeRequests(INITIAL_CHANGE_REQUESTS);
    setSystemUsers(INITIAL_SYSTEM_USERS);
    showNotification('Đã khôi phục toàn bộ dữ liệu mẫu ban đầu!');
  };

  // Card Actions for AI Topics
  const handleToggleSave = (topic: RecommendedTopic) => {
    const isSaved = savedTopics.some(t => t.id === topic.id);
    if (isSaved) {
      setSavedTopics(prev => prev.filter(t => t.id !== topic.id));
      showNotification(`Đã bỏ lưu đề tài "${topic.title}"`);
    } else {
      setSavedTopics(prev => [...prev, topic]);
      showNotification(`Đã lưu đề tài "${topic.title}" vào danh sách!`);
    }
  };

  const handleToggleCompare = (topic: RecommendedTopic) => {
    const isCompared = comparedTopics.some(t => t.id === topic.id);
    if (isCompared) {
      setComparedTopics(prev => prev.filter(t => t.id !== topic.id));
    } else {
      if (comparedTopics.length >= 3) {
        alert('Chỉ có thể so sánh tối đa 3 đề tài cùng lúc.');
        return;
      }
      setComparedTopics(prev => [...prev, topic]);
    }
  };

  const handleRemoveCompare = (topicId: string) => {
    setComparedTopics(prev => prev.filter(t => t.id !== topicId));
  };

  const handleReset = () => {
    setAnalysisResult(null);
    setActiveView('form');
    setCategoryFilter('All');
    setDifficultyFilter('All');
    setSearchQuery('');
  };

  // Filter topics
  const filteredTopics = (analysisResult?.topics || []).filter(t => {
    const matchesCategory = categoryFilter === 'All' || t.category === categoryFilter;
    const matchesDifficulty = difficultyFilter === 'All' || t.difficulty === difficultyFilter;
    const matchesSearch = 
      t.title.toLowerCase().includes(searchQuery.toLowerCase()) ||
      t.keywords.some(k => k.toLowerCase().includes(searchQuery.toLowerCase())) ||
      t.reasoning.toLowerCase().includes(searchQuery.toLowerCase());
    return matchesCategory && matchesDifficulty && matchesSearch;
  });

  const uniqueCategories = Array.from(
    new Set((analysisResult?.topics || []).map(t => t.category))
  );

  // Check current student registration status
  const currentStudentReg = registrations.find(r => r.studentEmail === (currentUser?.email || 'student@example.com'));

  return (
    <div className="min-h-screen bg-slate-50 bg-[radial-gradient(#e0f2fe_1px,transparent_1px)] [background-size:20px_20px] text-slate-800 font-sans antialiased selection:bg-sky-600 selection:text-white pb-20">
      {/* Header Navigation */}
      <Header
        currentUser={currentUser}
        onOpenCodeViewer={() => setIsCodeViewerOpen(true)}
        onLogout={() => setCurrentUser(null)}
      />

      {/* Global Notification Toast */}
      {successToast && (
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
          <div className="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-bold flex items-center justify-between shadow-lg shadow-emerald-500/5 animate-fadeIn">
            <div className="flex items-center gap-2">
              <Check className="w-4 h-4 text-emerald-600" />
              <span>{successToast}</span>
            </div>
            <button onClick={() => setSuccessToast(null)} className="text-slate-400 hover:text-slate-700">✕</button>
          </div>
        </div>
      )}

      <main className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
        {!currentUser ? (
          <LoginScreen
            onLoginSuccess={(user) => {
              setCurrentUser(user);
            }}
          />
        ) : (
          <>
            {/* ROLE 1: LECTURER VIEW */}
            {currentUser.role === 'lecturer' && (
              <LecturerDashboard
                projects={projects}
                registrations={registrations}
                changeRequests={changeRequests}
                onAddProject={handleAddProject}
                onUpdateProject={handleUpdateProject}
                onDeleteProject={handleDeleteProject}
                onReviewRegistration={handleReviewRegistration}
                onReviewChangeRequest={handleReviewChangeRequest}
              />
            )}

            {/* ROLE 2: ADMIN VIEW */}
            {currentUser.role === 'admin' && (
              <AdminDashboard
                users={systemUsers}
                onAddUser={handleAddUser}
                onToggleUserStatus={handleToggleUserStatus}
                onDeleteUser={handleDeleteUser}
                onResetAllData={handleResetAllData}
              />
            )}

            {/* ROLE 3: STUDENT VIEW */}
            {currentUser.role === 'student' && (
              <>
                {/* Student Current Status Banner */}
                {currentStudentReg && (
                  <div className={`mb-6 p-5 rounded-3xl border flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 shadow-xl ${
                    currentStudentReg.status === 'approved'
                      ? 'bg-emerald-50/90 border-emerald-200 text-emerald-950 shadow-emerald-500/5'
                      : currentStudentReg.status === 'rejected'
                      ? 'bg-rose-50/90 border-rose-200 text-rose-950 shadow-rose-500/5'
                      : 'bg-amber-50/90 border-amber-200 text-amber-950 shadow-amber-500/5'
                  }`}>
                    <div className="flex items-center gap-3.5">
                      <div className="p-3 rounded-2xl bg-white border border-slate-200 shadow-2xs">
                        <FileCheck2 className="w-6 h-6 text-sky-600" />
                      </div>
                      <div>
                        <div className="text-xs text-slate-500 font-bold uppercase tracking-wider">Trạng thái đăng ký đề tài của bạn:</div>
                        <div className="text-base font-black text-slate-900 mt-0.5">
                          {currentStudentReg.projectName}
                        </div>
                        <div className="text-xs text-slate-600 mt-0.5">
                          GVHD: <strong className="text-slate-900">{currentStudentReg.lecturerName}</strong> | Điểm khớp AI: <strong className="text-emerald-700 font-black">{currentStudentReg.matchingScore}%</strong>
                        </div>
                      </div>
                    </div>

                    <div className="flex items-center gap-2.5">
                      <span className={`px-3.5 py-1.5 rounded-full text-xs font-black uppercase tracking-wider ${
                        currentStudentReg.status === 'approved'
                          ? 'bg-emerald-100 text-emerald-800 border border-emerald-300'
                          : currentStudentReg.status === 'rejected'
                          ? 'bg-rose-100 text-rose-800 border border-rose-300'
                          : 'bg-amber-100 text-amber-800 border border-amber-300'
                      }`}>
                        {currentStudentReg.status === 'approved' ? '✓ ĐÃ ĐƯỢC DUYỆT' : currentStudentReg.status === 'rejected' ? '✕ BỊ TỪ CHỐI' : '⏳ CHỜ GV PHÊ DUYỆT'}
                      </span>

                      {currentStudentReg.status === 'approved' && (
                        <button
                          onClick={() => setIsStudentChangeModalOpen(true)}
                          className="px-3.5 py-1.5 rounded-full bg-purple-100 hover:bg-purple-200 text-purple-800 border border-purple-300 text-xs font-black transition flex items-center gap-1.5 shadow-2xs"
                        >
                          <ArrowRightLeft className="w-3.5 h-3.5" />
                          <span>Xin Đổi Đề Tài</span>
                        </button>
                      )}
                    </div>
                  </div>
                )}

                {/* Navigation Tabs (Form vs AI Results) */}
                <div className="flex items-center justify-between mb-8 border-b border-sky-100 pb-4">
                  <div className="flex items-center gap-2.5">
                    <button
                      onClick={() => setActiveView('form')}
                      className={`px-4 py-2.5 rounded-2xl text-xs font-black transition flex items-center gap-2 ${
                        activeView === 'form'
                          ? 'bg-sky-600 text-white shadow-md shadow-sky-600/25'
                          : 'bg-white text-slate-600 hover:text-slate-900 border border-slate-200 shadow-2xs'
                      }`}
                    >
                      <span>1. Nhập Hồ Sơ Sinh Viên</span>
                    </button>

                    {analysisResult && (
                      <button
                        onClick={() => setActiveView('results')}
                        className={`px-4 py-2.5 rounded-2xl text-xs font-black transition flex items-center gap-2 ${
                          activeView === 'results'
                            ? 'bg-sky-600 text-white shadow-md shadow-sky-600/25'
                            : 'bg-white text-slate-600 hover:text-slate-900 border border-slate-200 shadow-2xs'
                        }`}
                      >
                        <Sparkles className="w-3.5 h-3.5 text-amber-300" />
                        <span>2. Bảng Gợi Ý Đề Tài AI ({analysisResult.topics.length})</span>
                      </button>
                    )}
                  </div>

                  {activeView === 'results' && (
                    <button
                      onClick={() => setActiveView('form')}
                      className="text-xs text-sky-700 hover:text-sky-900 hover:underline flex items-center gap-1 font-bold"
                    >
                      <RefreshCw className="w-3.5 h-3.5" /> Chỉnh sửa hồ sơ
                    </button>
                  )}
                </div>

                {/* Error notification */}
                {errorMsg && (
                  <div className="mb-6 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-xs flex items-center gap-3 shadow-sm">
                    <AlertCircle className="w-5 h-5 shrink-0 text-red-500" />
                    <div>
                      <div className="font-bold mb-0.5">Không thể tạo gợi ý đề tài</div>
                      <div>{errorMsg}</div>
                    </div>
                  </div>
                )}

                {/* VIEW 1: PROFILE INPUT FORM */}
                {activeView === 'form' && (
                  <div className="max-w-4xl mx-auto space-y-6">
                    <div className="text-center space-y-2 mb-6">
                      <div className="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-sky-100 text-sky-800 text-xs font-bold uppercase tracking-wider border border-sky-200 mb-1">
                        <Sparkles className="w-3.5 h-3.5 text-sky-600" />
                        <span>Hệ Thống Trí Tuệ Nhân Tạo Khóa Luận Tốt Nghiệp</span>
                      </div>
                      <h2 className="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                        Khám Phá & Gợi Ý Đề Tài Tốt Nghiệp Chuẩn AI
                      </h2>
                      <p className="text-xs sm:text-sm text-slate-600 max-w-2xl mx-auto">
                        Khoa Công nghệ thông tin — Trường Đại học Hải Phòng. Nhập kỹ năng, điểm môn học và sở thích để nhận bộ đề tài phù hợp với năng lực của bạn.
                      </p>
                    </div>

                    <ProfileForm
                      initialProfile={profile}
                      onSubmit={handleGenerateRecommendations}
                      isLoading={isLoading}
                    />
                  </div>
                )}

                {/* VIEW 2: AI RECOMMENDATION DASHBOARD */}
                {activeView === 'results' && analysisResult && (
                  <div className="space-y-8">
                    {/* Readiness & Overall Assessment Banner */}
                    <AssessmentBanner
                      assessment={analysisResult.overallAssessment}
                      studentName={profile.studentName}
                    />

                    {/* Filter & Search Bar */}
                    <div className="bg-white border border-sky-100 rounded-3xl p-4 flex flex-col md:flex-row items-center justify-between gap-4 text-xs shadow-xl shadow-sky-100/40">
                      <div className="flex flex-wrap items-center gap-3 w-full md:w-auto">
                        <div className="flex items-center gap-2">
                          <SlidersHorizontal className="w-4 h-4 text-sky-600" />
                          <span className="font-bold text-slate-700">Lĩnh vực:</span>
                          <select
                            value={categoryFilter}
                            onChange={(e) => setCategoryFilter(e.target.value)}
                            className="bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-800 font-semibold focus:outline-none focus:border-sky-500 focus:bg-white transition"
                          >
                            <option value="All">Tất cả ({analysisResult.topics.length})</option>
                            {uniqueCategories.map((cat, i) => (
                              <option key={i} value={cat}>{cat}</option>
                            ))}
                          </select>
                        </div>

                        <div className="flex items-center gap-2">
                          <span className="font-bold text-slate-700">Độ khó:</span>
                          <select
                            value={difficultyFilter}
                            onChange={(e) => setDifficultyFilter(e.target.value)}
                            className="bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-slate-800 font-semibold focus:outline-none focus:border-sky-500 focus:bg-white transition"
                          >
                            <option value="All">Tất cả độ khó</option>
                            <option value="Vừa sức">Vừa sức</option>
                            <option value="Khá">Khá</option>
                            <option value="Thách thức">Thách thức</option>
                          </select>
                        </div>
                      </div>

                      <div className="relative w-full md:w-72">
                        <Search className="w-4 h-4 absolute left-3.5 top-3 text-slate-400" />
                        <input
                          type="text"
                          value={searchQuery}
                          onChange={(e) => setSearchQuery(e.target.value)}
                          placeholder="Tìm theo tên đề tài, từ khóa..."
                          className="w-full pl-10 pr-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:outline-none focus:border-sky-500 focus:bg-white transition"
                        />
                      </div>
                    </div>

                    {/* Topic Cards Grid */}
                    <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                      {filteredTopics.map((topic, index) => {
                        const isSaved = savedTopics.some(t => t.id === topic.id);
                        const isCompared = comparedTopics.some(t => t.id === topic.id);

                        return (
                          <TopicCard
                            key={topic.id || index}
                            topic={topic}
                            rank={index + 1}
                            isSaved={isSaved}
                            isCompared={isCompared}
                            onToggleSave={() => handleToggleSave(topic)}
                            onToggleCompare={() => handleToggleCompare(topic)}
                            onViewDetail={() => setDetailTopic(topic)}
                            onRegisterTopic={() => handleStudentRegisterTopic(topic)}
                          />
                        );
                      })}
                    </div>
                  </div>
                )}
              </>
            )}
          </>
        )}
      </main>

      {/* Floating Compare Bar */}
      {comparedTopics.length > 0 && (
        <div className="fixed bottom-6 left-1/2 -translate-x-1/2 z-40 bg-white/95 border border-sky-200 rounded-2xl px-5 py-3.5 shadow-2xl backdrop-blur-md flex items-center gap-4 animate-bounce-subtle text-slate-800">
          <div className="flex items-center gap-2">
            <Scale className="w-4 h-4 text-sky-600" />
            <span className="text-xs font-bold text-slate-800">
              Đang chọn so sánh: <strong className="text-sky-700">{comparedTopics.length}/3</strong> đề tài
            </span>
          </div>
          <div className="flex items-center gap-2">
            <button
              onClick={() => setIsCompareOpen(true)}
              className="px-4 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold transition shadow-md shadow-sky-600/30"
            >
              So Sánh Ngay
            </button>
            <button
              onClick={() => setComparedTopics([])}
              className="px-3 py-2 rounded-xl bg-slate-100 text-slate-600 hover:text-slate-900 text-xs font-semibold"
            >
              Hủy
            </button>
          </div>
        </div>
      )}

      {/* MODAL: DETAIL TOPIC */}
      {detailTopic && (
        <TopicDetailModal
          topic={detailTopic}
          studentProfile={profile}
          onClose={() => setDetailTopic(null)}
          isSaved={savedTopics.some(t => t.id === detailTopic.id)}
          onToggleSave={() => handleToggleSave(detailTopic)}
        />
      )}

      {/* MODAL: COMPARE TOPICS */}
      {isCompareOpen && (
        <CompareModal
          topics={comparedTopics}
          onClose={() => setIsCompareOpen(false)}
          onRemoveFromCompare={handleRemoveCompare}
        />
      )}

      {/* DRAWER: SAVED TOPICS */}
      <SavedTopicsDrawer
        isOpen={isSavedDrawerOpen}
        savedTopics={savedTopics}
        onClose={() => setIsSavedDrawerOpen(false)}
        onViewDetail={(topic) => {
          setDetailTopic(topic);
          setIsSavedDrawerOpen(false);
        }}
        onRemoveSaved={(topicId) => {
          setSavedTopics(prev => prev.filter(t => t.id !== topicId));
        }}
      />

      {/* MODAL: STUDENT PROJECT CHANGE REQUEST */}
      {isStudentChangeModalOpen && (
        <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-white border border-sky-100 rounded-3xl w-full max-w-lg p-6 space-y-5 shadow-2xl text-slate-800">
            <div className="flex items-center justify-between border-b border-slate-100 pb-3">
              <h3 className="text-base font-black text-slate-900 flex items-center gap-2">
                <ArrowRightLeft className="w-5 h-5 text-purple-600" />
                <span>Nộp Đơn Xin Đổi Đề Tài Tốt Nghiệp</span>
              </h3>
              <button onClick={() => setIsStudentChangeModalOpen(false)} className="text-slate-400 hover:text-slate-700">✕</button>
            </div>

            <form onSubmit={handleSubmitStudentChangeRequest} className="space-y-4 text-xs">
              <div className="p-3.5 bg-slate-50 rounded-2xl border border-slate-200">
                <div className="text-slate-500 text-[11px] font-semibold">Đề tài hiện tại đang được duyệt:</div>
                <div className="text-slate-900 font-bold mt-0.5">{currentStudentReg?.projectName || 'Đề tài hiện tại'}</div>
              </div>

              <div>
                <label className="block text-slate-700 font-bold mb-1.5">Chọn Đề Tài Mới Muốn Chuyển Sang (*):</label>
                <select
                  value={selectedTargetProject}
                  onChange={e => setSelectedTargetProject(e.target.value)}
                  className="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 font-medium focus:outline-none focus:border-sky-500 focus:bg-white"
                >
                  {projects.map(p => (
                    <option key={p.id} value={p.id}>
                      [{p.id}] {p.name} ({p.approvedStudents}/{p.maxStudents} SV)
                    </option>
                  ))}
                </select>
              </div>

              <div>
                <label className="block text-slate-700 font-bold mb-1.5">Lý Do Xin Đổi Đề Tài (*):</label>
                <textarea
                  rows={4}
                  value={changeReasonInput}
                  onChange={e => setChangeReasonInput(e.target.value)}
                  placeholder="Nêu rõ nguyện vọng định hướng nghề nghiệp, kỹ năng hoặc yêu cầu thay đổi..."
                  className="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:border-sky-500 focus:bg-white"
                  required
                />
              </div>

              <div className="flex justify-end gap-2.5 pt-3 border-t border-slate-100">
                <button
                  type="button"
                  onClick={() => setIsStudentChangeModalOpen(false)}
                  className="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-bold transition"
                >
                  Hủy Bỏ
                </button>
                <button
                  type="submit"
                  className="px-5 py-2.5 bg-purple-600 hover:bg-purple-700 text-white rounded-xl font-bold shadow-md shadow-purple-600/25 transition"
                >
                  Gửi Đơn Xin Đổi
                </button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* MODAL: LARAVEL 11 CODE VIEWER */}
      {isCodeViewerOpen && (
        <LaravelCodeViewerModal onClose={() => setIsCodeViewerOpen(false)} />
      )}
    </div>
  );
}
