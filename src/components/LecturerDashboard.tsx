import React, { useState } from 'react';
import { 
  Plus, 
  CheckCircle, 
  XCircle, 
  BookOpen, 
  UserCheck, 
  Search, 
  Edit3, 
  Trash2, 
  Sparkles, 
  ArrowRightLeft, 
  AlertCircle,
  Check,
  GraduationCap,
  Brain
} from 'lucide-react';
import { LecturerProject, StudentRegistration, ProjectChangeRequest } from '../types';

interface LecturerDashboardProps {
  projects: LecturerProject[];
  registrations: StudentRegistration[];
  changeRequests: ProjectChangeRequest[];
  onAddProject: (project: LecturerProject) => void;
  onUpdateProject: (project: LecturerProject) => void;
  onDeleteProject: (projectId: string) => void;
  onReviewRegistration: (regId: string, status: 'approved' | 'rejected', reason?: string) => void;
  onReviewChangeRequest: (reqId: string, status: 'approved' | 'rejected', note?: string) => void;
}

export const LecturerDashboard: React.FC<LecturerDashboardProps> = ({
  projects,
  registrations,
  changeRequests,
  onAddProject,
  onUpdateProject,
  onDeleteProject,
  onReviewRegistration,
  onReviewChangeRequest,
}) => {
  const [activeTab, setActiveTab] = useState<'projects' | 'registrations' | 'change_requests'>('projects');
  const [searchTerm, setSearchTerm] = useState('');
  const [feedbackMsg, setFeedbackMsg] = useState<{ type: 'success' | 'error'; text: string } | null>(null);

  // Modal States
  const [isAddModalOpen, setIsAddModalOpen] = useState(false);
  const [editingProject, setEditingProject] = useState<LecturerProject | null>(null);
  
  // Rejection modal state
  const [rejectingReg, setRejectingReg] = useState<StudentRegistration | null>(null);
  const [rejectReason, setRejectReason] = useState('');

  // AI Matching Students modal
  const [matchingProject, setMatchingProject] = useState<LecturerProject | null>(null);

  // New Project Form State
  const [formData, setFormData] = useState({
    id: `DT00${projects.length + 1}`,
    name: '',
    category: 'Trí tuệ nhân tạo',
    difficulty: 'Khá' as 'Vừa sức' | 'Khá' | 'Thách thức',
    maxStudents: 2,
    description: '',
    requiredSkills: 'Python, OpenCV, SQL',
    recommendedTech: 'Python 3.11, FastAPI, React',
  });

  const showToast = (type: 'success' | 'error', text: string) => {
    setFeedbackMsg({ type, text });
    setTimeout(() => setFeedbackMsg(null), 4000);
  };

  const handleOpenAdd = () => {
    setFormData({
      id: `DT00${projects.length + 1}`,
      name: '',
      category: 'Trí tuệ nhân tạo',
      difficulty: 'Khá',
      maxStudents: 2,
      description: '',
      requiredSkills: 'Python, Machine Learning, SQL',
      recommendedTech: 'Python 3.11, PyTorch, React 18',
    });
    setIsAddModalOpen(true);
  };

  const handleSaveNewProject = (e: React.FormEvent) => {
    e.preventDefault();
    if (!formData.name.trim()) {
      showToast('error', 'Vui lòng nhập tên đề tài.');
      return;
    }

    const newProj: LecturerProject = {
      id: formData.id || `DT00${Date.now().toString().slice(-3)}`,
      name: formData.name.trim(),
      category: formData.category,
      difficulty: formData.difficulty,
      maxStudents: Number(formData.maxStudents) || 2,
      approvedStudents: 0,
      pendingCount: 0,
      lecturerName: 'PGS.TS. Trần Thị Minh',
      lecturerEmail: 'giangvien@dhhp.edu.vn',
      description: formData.description.trim() || 'Đề tài nghiên cứu ứng dụng thực tiễn.',
      requiredSkills: formData.requiredSkills.split(',').map(s => s.trim()).filter(Boolean),
      recommendedTech: formData.recommendedTech.split(',').map(t => t.trim()).filter(Boolean),
      status: 'open',
    };

    onAddProject(newProj);
    setIsAddModalOpen(false);
    showToast('success', `Đã thêm thành công đề tài: "${newProj.name}"`);
  };

  const handleOpenEdit = (p: LecturerProject) => {
    setEditingProject(p);
  };

  const handleSaveEditedProject = (e: React.FormEvent) => {
    e.preventDefault();
    if (!editingProject || !editingProject.name.trim()) return;

    onUpdateProject(editingProject);
    setEditingProject(null);
    showToast('success', `Đã cập nhật thông tin đề tài "${editingProject.name}"`);
  };

  const handleDelete = (p: LecturerProject) => {
    if (p.approvedStudents > 0) {
      alert(`Không thể xóa đề tài "${p.name}" vì đã có ${p.approvedStudents} sinh viên được phê duyệt!`);
      return;
    }
    if (window.confirm(`Bạn có chắc chắn muốn xóa đề tài "${p.name}" (${p.id})?`)) {
      onDeleteProject(p.id);
      showToast('success', `Đã xóa đề tài ${p.id}`);
    }
  };

  const handleApproveReg = (reg: StudentRegistration) => {
    onReviewRegistration(reg.id, 'approved');
    showToast('success', `Đã duyệt sinh viên ${reg.studentName} vào đề tài "${reg.projectName}"`);
  };

  const handleOpenRejectReg = (reg: StudentRegistration) => {
    setRejectingReg(reg);
    setRejectReason('Điểm chuyên ngành hoặc kỹ năng chưa đạt yêu cầu của đề tài.');
  };

  const handleConfirmRejectReg = () => {
    if (!rejectingReg) return;
    onReviewRegistration(rejectingReg.id, 'rejected', rejectReason);
    setRejectingReg(null);
    showToast('success', `Đã từ chối đơn của ${rejectingReg.studentName}`);
  };

  const handleApproveChange = (cr: ProjectChangeRequest) => {
    onReviewChangeRequest(cr.id, 'approved', 'Đồng ý chuyển đổi theo nguyện vọng sinh viên.');
    showToast('success', `Đã duyệt đơn xin đổi đề tài của ${cr.studentName}`);
  };

  const handleRejectChange = (cr: ProjectChangeRequest) => {
    const note = prompt('Nhập lý do không đồng ý đổi đề tài:', 'Đề tài cũ đang trong giai đoạn triển khai quan trọng.');
    if (note !== null) {
      onReviewChangeRequest(cr.id, 'rejected', note);
      showToast('success', `Đã từ chối đơn xin đổi của ${cr.studentName}`);
    }
  };

  // Mock matching students for AI finder
  const getMockMatchedStudents = (proj: LecturerProject) => [
    { name: 'Nguyễn Văn An', code: 'SV2025001', gpa: 3.42, score: 94, skills: ['Python', 'OpenCV', 'SQL'], matched: 'Khớp 95% kỹ năng yêu cầu' },
    { name: 'Lê Thị Mai', code: 'SV2025002', gpa: 3.65, score: 89, skills: ['Python', 'PyTorch', 'React'], matched: 'Khớp 90% kỹ năng yêu cầu' },
    { name: 'Hoàng Minh Quân', code: 'SV2025005', gpa: 3.28, score: 85, skills: ['Python', 'FastAPI'], matched: 'Khớp 85% kỹ năng yêu cầu' },
  ];

  const filteredProjects = projects.filter(p => 
    p.name.toLowerCase().includes(searchTerm.toLowerCase()) ||
    p.category.toLowerCase().includes(searchTerm.toLowerCase()) ||
    p.id.toLowerCase().includes(searchTerm.toLowerCase())
  );

  const pendingRegCount = registrations.filter(r => r.status === 'pending').length;
  const pendingChangeCount = changeRequests.filter(r => r.status === 'pending').length;

  return (
    <div className="space-y-6">
      {/* Toast Feedback */}
      {feedbackMsg && (
        <div className={`p-4 rounded-2xl text-xs font-bold flex items-center justify-between shadow-lg transition-all animate-fadeIn ${
          feedbackMsg.type === 'success' 
            ? 'bg-emerald-50 border border-emerald-200 text-emerald-800' 
            : 'bg-rose-50 border border-rose-200 text-rose-800'
        }`}>
          <div className="flex items-center gap-2">
            {feedbackMsg.type === 'success' ? <Check className="w-4 h-4 text-emerald-600" /> : <AlertCircle className="w-4 h-4 text-rose-600" />}
            <span>{feedbackMsg.text}</span>
          </div>
          <button onClick={() => setFeedbackMsg(null)} className="text-slate-400 hover:text-slate-700">✕</button>
        </div>
      )}

      {/* Lecturer Header Profile Card */}
      <div className="bg-gradient-to-r from-sky-50 via-blue-50 to-indigo-50 border border-sky-100 rounded-3xl p-6 sm:p-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-6 shadow-xl shadow-sky-100/30">
        <div className="flex items-center gap-4">
          <div className="w-14 h-14 rounded-2xl bg-sky-600/10 border border-sky-200 flex items-center justify-center text-sky-600 shadow-inner">
            <GraduationCap className="w-8 h-8" />
          </div>
          <div>
            <div className="flex items-center gap-2">
              <span className="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-amber-50 text-amber-700 border border-amber-200">
                Giảng Viên Hướng Dẫn
              </span>
              <span className="text-xs text-slate-500 font-mono">Mã GV: GV001</span>
            </div>
            <h2 className="text-xl sm:text-2xl font-black text-slate-900 mt-1">PGS.TS. Trần Thị Minh</h2>
            <p className="text-xs text-slate-600 mt-0.5">
              Bộ môn Khoa học máy tính & Trí tuệ nhân tạo — Đại Học Hải Phòng
            </p>
          </div>
        </div>

        <div className="flex items-center gap-3">
          <div className="bg-white px-4 py-2.5 rounded-2xl text-center border border-sky-100 shadow-2xs">
            <div className="text-xl font-black text-sky-600">{projects.length}</div>
            <div className="text-[11px] text-slate-500 font-medium">Đề tài quản lý</div>
          </div>
          <div className="bg-white px-4 py-2.5 rounded-2xl text-center border border-sky-100 shadow-2xs">
            <div className="text-xl font-black text-amber-600">{pendingRegCount}</div>
            <div className="text-[11px] text-slate-500 font-medium">Đơn chờ duyệt</div>
          </div>
          <div className="bg-white px-4 py-2.5 rounded-2xl text-center border border-sky-100 shadow-2xs">
            <div className="text-xl font-black text-purple-600">{pendingChangeCount}</div>
            <div className="text-[11px] text-slate-500 font-medium">Đơn xin đổi</div>
          </div>
        </div>
      </div>

      {/* Action Toolbar & Navigation Tabs */}
      <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-200 pb-4">
        <div className="flex flex-wrap items-center gap-2">
          <button
            onClick={() => setActiveTab('projects')}
            className={`px-4 py-2.5 rounded-2xl text-xs font-bold transition flex items-center gap-2 ${
              activeTab === 'projects'
                ? 'bg-sky-600 text-white shadow-md shadow-sky-600/20 font-black'
                : 'bg-white text-slate-600 hover:text-slate-900 border border-slate-200'
            }`}
          >
            <BookOpen className="w-4 h-4" />
            <span>Danh Sách Đề Tài ({projects.length})</span>
          </button>

          <button
            onClick={() => setActiveTab('registrations')}
            className={`px-4 py-2.5 rounded-2xl text-xs font-bold transition flex items-center gap-2 relative ${
              activeTab === 'registrations'
                ? 'bg-sky-600 text-white shadow-md shadow-sky-600/20 font-black'
                : 'bg-white text-slate-600 hover:text-slate-900 border border-slate-200'
            }`}
          >
            <UserCheck className="w-4 h-4" />
            <span>Sinh Viên Đăng Ký ({registrations.length})</span>
            {pendingRegCount > 0 && (
              <span className="px-1.5 py-0.2 rounded-full text-[10px] font-black bg-amber-500 text-white">
                {pendingRegCount}
              </span>
            )}
          </button>

          <button
            onClick={() => setActiveTab('change_requests')}
            className={`px-4 py-2.5 rounded-2xl text-xs font-bold transition flex items-center gap-2 relative ${
              activeTab === 'change_requests'
                ? 'bg-sky-600 text-white shadow-md shadow-sky-600/20 font-black'
                : 'bg-white text-slate-600 hover:text-slate-900 border border-slate-200'
            }`}
          >
            <ArrowRightLeft className="w-4 h-4" />
            <span>Đơn Xin Đổi Đề Tài ({changeRequests.length})</span>
            {pendingChangeCount > 0 && (
              <span className="px-1.5 py-0.2 rounded-full text-[10px] font-black bg-purple-500 text-white">
                {pendingChangeCount}
              </span>
            )}
          </button>
        </div>

        <button
          onClick={handleOpenAdd}
          className="px-4 py-2.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-black transition flex items-center justify-center gap-2 shadow-md shadow-emerald-600/20 cursor-pointer shrink-0"
        >
          <Plus className="w-4 h-4" />
          <span>+ Ra Đề Tài Mới</span>
        </button>
      </div>

      {/* TAB 1: PROJECTS MANAGEMENT */}
      {activeTab === 'projects' && (
        <div className="space-y-4">
          {/* Search bar */}
          <div className="flex items-center justify-between gap-4 bg-white border border-sky-100 p-3.5 rounded-2xl shadow-2xs">
            <div className="relative flex-1">
              <Search className="w-4 h-4 absolute left-3.5 top-3 text-slate-400" />
              <input
                type="text"
                value={searchTerm}
                onChange={(e) => setSearchTerm(e.target.value)}
                placeholder="Tìm kiếm theo mã đề tài, tên đề tài hoặc lĩnh vực..."
                className="w-full pl-10 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-sky-500"
              />
            </div>
            <span className="text-xs text-slate-500 font-bold shrink-0">
              Có {filteredProjects.length} đề tài
            </span>
          </div>

          <div className="grid grid-cols-1 gap-4">
            {filteredProjects.map((p) => (
              <div
                key={p.id}
                className="bg-white border border-sky-100 hover:border-sky-300 rounded-3xl p-5 shadow-md shadow-sky-100/30 transition flex flex-col md:flex-row items-start md:items-center justify-between gap-5"
              >
                <div className="space-y-2 flex-1">
                  <div className="flex flex-wrap items-center gap-2">
                    <span className="font-mono px-2.5 py-0.5 bg-slate-100 text-sky-800 font-bold rounded-lg text-xs border border-slate-200">
                      {p.id}
                    </span>
                    <span className="px-2.5 py-0.5 bg-sky-50 text-sky-700 font-bold rounded-lg text-xs border border-sky-200">
                      {p.category}
                    </span>
                    <span className="px-2.5 py-0.5 bg-purple-50 text-purple-700 font-bold rounded-lg text-xs border border-purple-200">
                      Độ khó: {p.difficulty}
                    </span>
                    <span className={`px-2.5 py-0.5 rounded-lg text-xs font-bold ${
                      p.status === 'open' 
                        ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' 
                        : 'bg-slate-100 text-slate-500'
                    }`}>
                      {p.status === 'open' ? '● Đang mở nhận SV' : 'Đã đủ số lượng'}
                    </span>
                  </div>

                  <h3 className="text-base font-bold text-slate-900">{p.name}</h3>
                  <p className="text-xs text-slate-600 line-clamp-2 leading-relaxed">{p.description}</p>

                  <div className="flex flex-wrap items-center gap-4 text-xs text-slate-600 pt-1">
                    <div>
                      <span className="text-slate-500">Chỉ tiêu: </span>
                      <strong className="text-amber-700">{p.approvedStudents}/{p.maxStudents}</strong> sinh viên
                    </div>
                    {p.pendingCount > 0 && (
                      <div className="px-2 py-0.5 bg-amber-50 text-amber-800 font-bold rounded-lg border border-amber-200 text-[11px]">
                        {p.pendingCount} đơn chờ duyệt
                      </div>
                    )}
                    <div className="text-slate-500">
                      <span>Kỹ năng: </span>
                      <span className="text-slate-700 font-semibold">{p.requiredSkills.join(', ')}</span>
                    </div>
                  </div>
                </div>

                {/* Project Action Buttons */}
                <div className="flex flex-wrap items-center gap-2 shrink-0 w-full md:w-auto justify-end border-t md:border-t-0 pt-3 md:pt-0 border-slate-100">
                  <button
                    onClick={() => setMatchingProject(p)}
                    className="px-3 py-2 rounded-xl bg-sky-50 hover:bg-sky-100 text-sky-800 border border-sky-200 text-xs font-bold transition flex items-center gap-1.5"
                    title="Tìm sinh viên phù hợp bằng AI"
                  >
                    <Brain className="w-3.5 h-3.5 text-sky-600" />
                    <span>Gợi ý SV (AI)</span>
                  </button>

                  <button
                    onClick={() => handleOpenEdit(p)}
                    className="px-3 py-2 rounded-xl bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-bold transition flex items-center gap-1.5"
                  >
                    <Edit3 className="w-3.5 h-3.5" />
                    <span>Sửa</span>
                  </button>

                  <button
                    onClick={() => handleDelete(p)}
                    className="px-3 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold transition flex items-center gap-1.5"
                    title="Xóa đề tài"
                  >
                    <Trash2 className="w-3.5 h-3.5" />
                    <span>Xóa</span>
                  </button>
                </div>
              </div>
            ))}
          </div>
        </div>
      )}

      {/* TAB 2: REGISTRATIONS REVIEW */}
      {activeTab === 'registrations' && (
        <div className="bg-white border border-sky-100 rounded-3xl overflow-hidden shadow-xl shadow-sky-100/30">
          <div className="p-4 sm:p-5 border-b border-slate-100 text-xs font-bold text-slate-900 flex items-center justify-between bg-sky-50/40">
            <span className="text-sm">Danh Sách Đơn Đăng Ký Cần Phê Duyệt</span>
            <span className="text-slate-500 font-normal">Tổng: {registrations.length} đơn</span>
          </div>

          <div className="divide-y divide-slate-100 text-xs">
            {registrations.length === 0 ? (
              <div className="p-12 text-center text-slate-400">Chưa có đơn đăng ký nào.</div>
            ) : (
              registrations.map(r => (
                <div key={r.id} className="p-5 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 hover:bg-sky-50/30 transition">
                  <div className="space-y-1.5 flex-1">
                    <div className="flex flex-wrap items-center gap-2">
                      <span className="font-bold text-slate-900 text-sm">{r.studentName}</span>
                      <span className="font-mono text-slate-500 text-xs">({r.studentCode})</span>
                      <span className="px-2 py-0.5 bg-amber-50 text-amber-800 font-bold rounded-lg border border-amber-200 text-[11px]">
                        GPA: {r.gpa}
                      </span>
                      <span className="px-2 py-0.5 bg-sky-50 text-sky-800 font-black rounded-lg border border-sky-200 text-[11px] flex items-center gap-1">
                        <Sparkles className="w-3 h-3 text-amber-500" /> Match: {r.matchingScore}%
                      </span>
                    </div>

                    <div className="text-slate-800 font-bold text-xs">
                      Đề tài đăng ký: <span className="text-sky-700">{r.projectName}</span>
                    </div>
                    <div className="text-slate-400 text-[11px]">Thời gian nộp: {r.registeredAt}</div>

                    {r.rejectionReason && (
                      <div className="text-rose-700 text-[11px] bg-rose-50 p-2.5 rounded-xl border border-rose-200 mt-1">
                        Lý do từ chối: {r.rejectionReason}
                      </div>
                    )}
                  </div>

                  <div className="flex items-center gap-2 shrink-0">
                    {r.status === 'pending' ? (
                      <>
                        <button
                          onClick={() => handleApproveReg(r)}
                          className="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold flex items-center gap-1.5 transition shadow-xs"
                        >
                          <CheckCircle className="w-4 h-4" /> Duyệt
                        </button>
                        <button
                          onClick={() => handleOpenRejectReg(r)}
                          className="px-3.5 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 rounded-xl font-bold flex items-center gap-1.5 transition"
                        >
                          <XCircle className="w-4 h-4" /> Từ chối
                        </button>
                      </>
                    ) : (
                      <span className={`px-3 py-1.5 rounded-xl font-black text-xs ${
                        r.status === 'approved' 
                          ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' 
                          : 'bg-rose-50 text-rose-700 border border-rose-200'
                      }`}>
                        {r.status === 'approved' ? '✓ ĐÃ DUYỆT' : '✕ ĐÃ TỪ CHỐI'}
                      </span>
                    )}
                  </div>
                </div>
              ))
            )}
          </div>
        </div>
      )}

      {/* TAB 3: CHANGE REQUESTS */}
      {activeTab === 'change_requests' && (
        <div className="bg-white border border-sky-100 rounded-3xl overflow-hidden shadow-xl shadow-sky-100/30">
          <div className="p-4 sm:p-5 border-b border-slate-100 text-xs font-bold text-slate-900 flex items-center justify-between bg-sky-50/40">
            <span className="text-sm">Danh Sách Đơn Xin Đổi Đề Tài Từ Sinh Viên</span>
            <span className="text-slate-500 font-normal">Tổng: {changeRequests.length} đơn</span>
          </div>

          <div className="divide-y divide-slate-100 text-xs">
            {changeRequests.length === 0 ? (
              <div className="p-12 text-center text-slate-400">Chưa có đơn xin đổi đề tài nào.</div>
            ) : (
              changeRequests.map(cr => (
                <div key={cr.id} className="p-5 space-y-3">
                  <div className="flex flex-col md:flex-row items-start md:items-center justify-between gap-3">
                    <div className="flex items-center gap-2">
                      <span className="font-bold text-slate-900 text-sm">{cr.studentName}</span>
                      <span className="font-mono text-slate-500 text-xs">({cr.studentCode})</span>
                      <span className="text-slate-400 text-[11px]">Nộp lúc: {cr.requestedAt}</span>
                    </div>

                    <div className="flex items-center gap-2">
                      {cr.status === 'pending' ? (
                        <>
                          <button
                            onClick={() => handleApproveChange(cr)}
                            className="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold flex items-center gap-1.5 transition shadow-xs"
                          >
                            <CheckCircle className="w-4 h-4" /> Đồng ý đổi
                          </button>
                          <button
                            onClick={() => handleRejectChange(cr)}
                            className="px-3.5 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 rounded-xl font-bold flex items-center gap-1.5 transition"
                          >
                            <XCircle className="w-4 h-4" /> Không đồng ý
                          </button>
                        </>
                      ) : (
                        <span className={`px-3 py-1.5 rounded-xl font-black text-xs ${
                          cr.status === 'approved' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200'
                        }`}>
                          {cr.status === 'approved' ? '✓ ĐÃ ĐỒNG Ý ĐỔI' : '✕ ĐÃ TỪ CHỐI'}
                        </span>
                      )}
                    </div>
                  </div>

                  {/* Transfer Comparison Box */}
                  <div className="grid grid-cols-1 md:grid-cols-2 gap-3 p-3.5 bg-slate-50 rounded-2xl border border-slate-200">
                    <div className="text-xs space-y-1">
                      <div className="text-slate-500 font-bold uppercase text-[10px]">Đề tài hiện tại (Cũ):</div>
                      <div className="text-slate-800 font-semibold">{cr.currentProjectName}</div>
                    </div>
                    <div className="text-xs space-y-1">
                      <div className="text-sky-700 font-bold uppercase text-[10px]">Đề tài muốn chuyển sang (Mới):</div>
                      <div className="text-emerald-700 font-bold">{cr.requestedProjectName}</div>
                    </div>
                  </div>

                  <div className="p-3 bg-sky-50/50 rounded-xl text-xs text-slate-700 border border-sky-100">
                    <span className="font-bold text-slate-900">Lý do xin đổi: </span>
                    <span>{cr.reason}</span>
                  </div>

                  {cr.reviewNote && (
                    <div className="text-[11px] text-amber-800 italic">
                      Ý kiến phản hồi: {cr.reviewNote}
                    </div>
                  )}
                </div>
              ))
            )}
          </div>
        </div>
      )}

      {/* MODAL: ADD NEW PROJECT */}
      {isAddModalOpen && (
        <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-white border border-sky-100 rounded-3xl w-full max-w-2xl max-h-[90vh] overflow-y-auto p-6 space-y-5 shadow-2xl">
            <div className="flex items-center justify-between border-b border-slate-100 pb-3">
              <h3 className="text-base font-black text-slate-900 flex items-center gap-2">
                <Plus className="w-5 h-5 text-emerald-600" /> Ra Đề Tài Tốt Nghiệp Mới
              </h3>
              <button onClick={() => setIsAddModalOpen(false)} className="text-slate-400 hover:text-slate-900">✕</button>
            </div>

            <form onSubmit={handleSaveNewProject} className="space-y-4 text-xs">
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label className="block text-slate-700 font-bold mb-1">Mã Đề Tài</label>
                  <input
                    type="text"
                    value={formData.id}
                    onChange={e => setFormData({ ...formData, id: e.target.value })}
                    className="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 font-mono"
                    required
                  />
                </div>

                <div>
                  <label className="block text-slate-700 font-bold mb-1">Lĩnh Vực</label>
                  <select
                    value={formData.category}
                    onChange={e => setFormData({ ...formData, category: e.target.value })}
                    className="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 font-semibold"
                  >
                    <option value="Trí tuệ nhân tạo">Trí tuệ nhân tạo</option>
                    <option value="Công nghệ phần mềm">Công nghệ phần mềm</option>
                    <option value="Khoa học dữ liệu">Khoa học dữ liệu</option>
                    <option value="An toàn thông tin">An toàn thông tin</option>
                    <option value="Hệ thống nhúng & IoT">Hệ thống nhúng & IoT</option>
                  </select>
                </div>
              </div>

              <div>
                <label className="block text-slate-700 font-bold mb-1">Tên Đề Tài (*)</label>
                <input
                  type="text"
                  value={formData.name}
                  onChange={e => setFormData({ ...formData, name: e.target.value })}
                  placeholder="Nhập tên đề tài tiếng Việt..."
                  className="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 font-bold focus:outline-none focus:border-sky-500"
                  required
                />
              </div>

              <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label className="block text-slate-700 font-bold mb-1">Độ Khó Đề Tài</label>
                  <select
                    value={formData.difficulty}
                    onChange={e => setFormData({ ...formData, difficulty: e.target.value as any })}
                    className="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 font-semibold"
                  >
                    <option value="Vừa sức">Vừa sức</option>
                    <option value="Khá">Khá</option>
                    <option value="Thách thức">Thách thức</option>
                  </select>
                </div>

                <div>
                  <label className="block text-slate-700 font-bold mb-1">Số Sinh Viên Tối Đa (Max)</label>
                  <input
                    type="number"
                    min="1"
                    max="5"
                    value={formData.maxStudents}
                    onChange={e => setFormData({ ...formData, maxStudents: Number(e.target.value) })}
                    className="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 font-bold"
                  />
                </div>
              </div>

              <div>
                <label className="block text-slate-700 font-bold mb-1">Mô Tả Bài Toán & Mục Tiêu Nghiên Cứu</label>
                <textarea
                  rows={3}
                  value={formData.description}
                  onChange={e => setFormData({ ...formData, description: e.target.value })}
                  placeholder="Mô tả tóm tắt nội dung thực hiện, kết quả đầu ra..."
                  className="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-900"
                />
              </div>

              <div>
                <label className="block text-slate-700 font-bold mb-1">Yêu Cầu Kỹ Năng (phân cách bằng dấu phẩy)</label>
                <input
                  type="text"
                  value={formData.requiredSkills}
                  onChange={e => setFormData({ ...formData, requiredSkills: e.target.value })}
                  className="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-900"
                />
              </div>

              <div>
                <label className="block text-slate-700 font-bold mb-1">Công Nghệ Đề Xuất</label>
                <input
                  type="text"
                  value={formData.recommendedTech}
                  onChange={e => setFormData({ ...formData, recommendedTech: e.target.value })}
                  className="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-900"
                />
              </div>

              <div className="flex justify-end gap-3 pt-3 border-t border-slate-100">
                <button
                  type="button"
                  onClick={() => setIsAddModalOpen(false)}
                  className="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-bold"
                >
                  Hủy Bỏ
                </button>
                <button
                  type="submit"
                  className="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-black shadow-md shadow-emerald-600/20"
                >
                  ✓ Lưu Đề Tài
                </button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* MODAL: EDIT PROJECT */}
      {editingProject && (
        <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-white border border-sky-100 rounded-3xl w-full max-w-2xl max-h-[90vh] overflow-y-auto p-6 space-y-5 shadow-2xl">
            <div className="flex items-center justify-between border-b border-slate-100 pb-3">
              <h3 className="text-base font-black text-slate-900 flex items-center gap-2">
                <Edit3 className="w-5 h-5 text-sky-600" /> Chỉnh Sửa Đề Tài ({editingProject.id})
              </h3>
              <button onClick={() => setEditingProject(null)} className="text-slate-400 hover:text-slate-900">✕</button>
            </div>

            <form onSubmit={handleSaveEditedProject} className="space-y-4 text-xs">
              <div>
                <label className="block text-slate-700 font-bold mb-1">Tên Đề Tài</label>
                <input
                  type="text"
                  value={editingProject.name}
                  onChange={e => setEditingProject({ ...editingProject, name: e.target.value })}
                  className="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 font-bold focus:outline-none focus:border-sky-500"
                  required
                />
              </div>

              <div className="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                  <label className="block text-slate-700 font-bold mb-1">Lĩnh Vực</label>
                  <input
                    type="text"
                    value={editingProject.category}
                    onChange={e => setEditingProject({ ...editingProject, category: e.target.value })}
                    className="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-900"
                  />
                </div>
                <div>
                  <label className="block text-slate-700 font-bold mb-1">Độ Khó</label>
                  <select
                    value={editingProject.difficulty}
                    onChange={e => setEditingProject({ ...editingProject, difficulty: e.target.value as any })}
                    className="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-900"
                  >
                    <option value="Vừa sức">Vừa sức</option>
                    <option value="Khá">Khá</option>
                    <option value="Thách thức">Thách thức</option>
                  </select>
                </div>
                <div>
                  <label className="block text-slate-700 font-bold mb-1">SV Tối Đa</label>
                  <input
                    type="number"
                    min="1"
                    max="5"
                    value={editingProject.maxStudents}
                    onChange={e => setEditingProject({ ...editingProject, maxStudents: Number(e.target.value) })}
                    className="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 font-bold"
                  />
                </div>
              </div>

              <div>
                <label className="block text-slate-700 font-bold mb-1">Mô Tả Đề Tài</label>
                <textarea
                  rows={3}
                  value={editingProject.description}
                  onChange={e => setEditingProject({ ...editingProject, description: e.target.value })}
                  className="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-900"
                />
              </div>

              <div className="flex justify-end gap-3 pt-3 border-t border-slate-100">
                <button
                  type="button"
                  onClick={() => setEditingProject(null)}
                  className="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-bold"
                >
                  Hủy
                </button>
                <button
                  type="submit"
                  className="px-5 py-2 bg-sky-600 hover:bg-sky-700 text-white rounded-xl font-black shadow-md shadow-sky-600/20"
                >
                  ✓ Cập Nhật Đề Tài
                </button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* MODAL: REJECT REGISTRATION REASON */}
      {rejectingReg && (
        <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-white border border-rose-200 rounded-3xl w-full max-w-md p-6 space-y-4 shadow-2xl">
            <div className="flex items-center justify-between border-b border-slate-100 pb-2">
              <h3 className="text-sm font-bold text-rose-700 flex items-center gap-2">
                <XCircle className="w-5 h-5 text-rose-600" /> Từ Chối Đơn Đăng Ký
              </h3>
              <button onClick={() => setRejectingReg(null)} className="text-slate-400 hover:text-slate-900">✕</button>
            </div>

            <p className="text-xs text-slate-600">
              Bạn đang từ chối đơn của sinh viên <strong>{rejectingReg.studentName}</strong> ({rejectingReg.studentCode}).
            </p>

            <div>
              <label className="block text-xs font-bold text-slate-700 mb-1">Nhập Lý Do Từ Chối:</label>
              <textarea
                rows={3}
                value={rejectReason}
                onChange={e => setRejectReason(e.target.value)}
                className="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900"
              />
            </div>

            <div className="flex justify-end gap-2 pt-2">
              <button
                onClick={() => setRejectingReg(null)}
                className="px-3.5 py-2 bg-slate-100 text-slate-700 rounded-xl text-xs font-bold hover:bg-slate-200"
              >
                Hủy
              </button>
              <button
                onClick={handleConfirmRejectReg}
                className="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-black"
              >
                Xác Nhận Từ Chối
              </button>
            </div>
          </div>
        </div>
      )}

      {/* MODAL: AI STUDENT MATCHER */}
      {matchingProject && (
        <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-white border border-sky-100 rounded-3xl w-full max-w-2xl max-h-[85vh] overflow-y-auto p-6 space-y-4 shadow-2xl">
            <div className="flex items-center justify-between border-b border-slate-100 pb-3">
              <div>
                <h3 className="text-sm font-black text-sky-900 flex items-center gap-2">
                  <Brain className="w-5 h-5 text-sky-600" />
                  <span>AI Gợi Ý Sinh Viên Phù Hợp Cho Đề Tài</span>
                </h3>
                <div className="text-xs text-slate-700 font-bold mt-1">{matchingProject.name}</div>
              </div>
              <button onClick={() => setMatchingProject(null)} className="text-slate-400 hover:text-slate-900">✕</button>
            </div>

            <div className="space-y-3 pt-1">
              {getMockMatchedStudents(matchingProject).map((stu, idx) => (
                <div key={idx} className="p-4 rounded-2xl bg-sky-50/50 border border-sky-100 flex items-center justify-between gap-3 shadow-2xs">
                  <div className="space-y-1 text-xs">
                    <div className="flex items-center gap-2">
                      <span className="font-bold text-slate-900 text-sm">{stu.name}</span>
                      <span className="font-mono text-slate-500">({stu.code})</span>
                      <span className="text-amber-700 font-bold bg-amber-50 px-2 py-0.5 rounded border border-amber-200">GPA: {stu.gpa}</span>
                    </div>
                    <div className="text-slate-600 text-[11px]">Kỹ năng: {stu.skills.join(', ')}</div>
                    <div className="text-emerald-700 text-[11px] font-bold">{stu.matched}</div>
                  </div>

                  <div className="text-right shrink-0">
                    <div className="text-2xl font-black text-emerald-700">{stu.score}%</div>
                    <div className="text-[10px] text-slate-500 font-bold uppercase">Điểm tương đồng</div>
                  </div>
                </div>
              ))}
            </div>

            <div className="flex justify-end pt-3 border-t border-slate-100">
              <button
                onClick={() => setMatchingProject(null)}
                className="px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white rounded-xl text-xs font-bold"
              >
                Đóng
              </button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
};
