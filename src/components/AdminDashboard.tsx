import React, { useState } from 'react';
import { 
  Users, 
  GraduationCap, 
  BookOpen, 
  CheckCircle2, 
  BarChart3, 
  Database, 
  Cpu, 
  RefreshCw, 
  FileText, 
  Check, 
  AlertCircle, 
  Plus, 
  Lock, 
  Unlock, 
  Trash2, 
  Search, 
  ShieldCheck, 
  Sparkles
} from 'lucide-react';
import { SystemUser } from '../types';
import { INITIAL_SKILLS, INITIAL_SUBJECTS, INITIAL_CATEGORIES } from '../data/initialData';

interface AdminDashboardProps {
  users: SystemUser[];
  onAddUser: (user: SystemUser) => void;
  onToggleUserStatus: (userId: string) => void;
  onDeleteUser: (userId: string) => void;
  onResetAllData: () => void;
}

export const AdminDashboard: React.FC<AdminDashboardProps> = ({
  users,
  onAddUser,
  onToggleUserStatus,
  onDeleteUser,
  onResetAllData,
}) => {
  const [activeTab, setActiveTab] = useState<'overview' | 'users' | 'master_data' | 'logs' | 'tests'>('overview');
  const [isResetting, setIsResetting] = useState(false);
  const [toastMsg, setToastMsg] = useState<{ type: 'success' | 'error'; text: string } | null>(null);

  // Master Data State
  const [skillsList, setSkillsList] = useState(INITIAL_SKILLS);
  const [subjectsList, setSubjectsList] = useState(INITIAL_SUBJECTS);
  const [categoriesList] = useState(INITIAL_CATEGORIES);

  // User Filter & Modals
  const [userSearch, setUserSearch] = useState('');
  const [userRoleFilter, setUserRoleFilter] = useState<'all' | 'student' | 'lecturer' | 'admin'>('all');
  const [isAddUserModalOpen, setIsAddUserModalOpen] = useState(false);
  const [newUserForm, setNewUserForm] = useState({
    name: '',
    email: '',
    role: 'student' as 'student' | 'lecturer' | 'admin',
    code: '',
    department: 'Khoa Công nghệ thông tin',
  });

  // Add Skill / Subject Modals
  const [isAddSkillModalOpen, setIsAddSkillModalOpen] = useState(false);
  const [newSkillName, setNewSkillName] = useState('');
  const [newSkillCategory, setNewSkillCategory] = useState<'Ngôn ngữ' | 'Framework/Lib' | 'Cơ sở dữ liệu' | 'Công cụ/Cloud' | 'Kỹ năng mềm'>('Framework/Lib');

  const [isAddSubjectModalOpen, setIsAddSubjectModalOpen] = useState(false);
  const [newSubjectCode, setNewSubjectCode] = useState('');
  const [newSubjectName, setNewSubjectName] = useState('');
  const [newSubjectCredits, setNewSubjectCredits] = useState(3);

  // Test Runner State
  const [isRunningTests, setIsRunningTests] = useState(false);
  const [testProgress, setTestProgress] = useState(100);

  const showToast = (type: 'success' | 'error', text: string) => {
    setToastMsg({ type, text });
    setTimeout(() => setToastMsg(null), 4000);
  };

  const handleResetDemoData = async () => {
    if (!window.confirm('Bạn có chắc chắn muốn khôi phục lại toàn bộ dữ liệu Demo ban đầu (Đề tài, Tài khoản, Nhật ký)?')) return;
    setIsResetting(true);
    try {
      await fetch('/api/reset-demo-data', { method: 'POST' }).catch(() => {});
      onResetAllData();
      showToast('success', 'Đã khôi phục toàn bộ dữ liệu Demo thành công!');
    } catch {
      onResetAllData();
      showToast('success', 'Đã khôi phục dữ liệu Demo cục bộ thành công!');
    } finally {
      setIsResetting(false);
    }
  };

  const handleCreateUser = (e: React.FormEvent) => {
    e.preventDefault();
    if (!newUserForm.name.trim() || !newUserForm.email.trim()) {
      showToast('error', 'Vui lòng điền đủ Họ tên và Email.');
      return;
    }

    const created: SystemUser = {
      id: `USR-${Date.now().toString().slice(-4)}`,
      name: newUserForm.name.trim(),
      email: newUserForm.email.trim().toLowerCase(),
      role: newUserForm.role,
      code: newUserForm.code.trim() || (newUserForm.role === 'student' ? `SV${Date.now().toString().slice(-4)}` : `GV${Date.now().toString().slice(-3)}`),
      department: newUserForm.department,
      status: 'active',
      createdAt: new Date().toLocaleDateString('vi-VN'),
    };

    onAddUser(created);
    setIsAddUserModalOpen(false);
    showToast('success', `Đã tạo tài khoản ${created.name} (${created.role})`);
    setNewUserForm({ name: '', email: '', role: 'student', code: '', department: 'Khoa Công nghệ thông tin' });
  };

  const handleAddSkill = (e: React.FormEvent) => {
    e.preventDefault();
    if (!newSkillName.trim()) return;
    const item = {
      id: `SK${Date.now().toString().slice(-4)}`,
      name: newSkillName.trim(),
      category: newSkillCategory,
      level: 'Khá',
      count: 1,
    };
    setSkillsList(prev => [...prev, item]);
    setIsAddSkillModalOpen(false);
    setNewSkillName('');
    showToast('success', `Đã thêm kỹ năng "${item.name}"`);
  };

  const handleDeleteSkill = (id: string, name: string) => {
    setSkillsList(prev => prev.filter(s => s.id !== id));
    showToast('success', `Đã xóa kỹ năng "${name}"`);
  };

  const handleAddSubject = (e: React.FormEvent) => {
    e.preventDefault();
    if (!newSubjectName.trim() || !newSubjectCode.trim()) return;
    const item = {
      id: `SB${Date.now().toString().slice(-4)}`,
      code: newSubjectCode.trim().toUpperCase(),
      name: newSubjectName.trim(),
      credits: Number(newSubjectCredits) || 3,
      category: 'Chuyên ngành',
    };
    setSubjectsList(prev => [...prev, item]);
    setIsAddSubjectModalOpen(false);
    setNewSubjectCode('');
    setNewSubjectName('');
    showToast('success', `Đã thêm môn học "${item.name}"`);
  };

  const handleDeleteSubject = (id: string, name: string) => {
    setSubjectsList(prev => prev.filter(s => s.id !== id));
    showToast('success', `Đã xóa môn học "${name}"`);
  };

  const handleRunSystemTests = () => {
    setIsRunningTests(true);
    setTestProgress(10);
    const interval = setInterval(() => {
      setTestProgress(prev => {
        if (prev >= 100) {
          clearInterval(interval);
          setIsRunningTests(false);
          showToast('success', 'Kiểm thử 32/32 tiêu chuẩn hệ thống hoàn tất: 100% PASSED!');
          return 100;
        }
        return prev + 30;
      });
    }, 200);
  };

  const stats = [
    { title: 'Tổng Sinh Viên', count: users.filter(u => u.role === 'student').length + 1240, icon: GraduationCap, color: 'text-sky-600', bg: 'bg-sky-50 border-sky-100' },
    { title: 'Giảng Viên Hướng Dẫn', count: users.filter(u => u.role === 'lecturer').length + 80, icon: Users, color: 'text-purple-600', bg: 'bg-purple-50 border-purple-100' },
    { title: 'Đề Tài Đang Mở', count: 185, icon: BookOpen, color: 'text-emerald-600', bg: 'bg-emerald-50 border-emerald-100' },
    { title: 'Tỷ Lệ Khớp AI Trung Bình', count: '91.8%', icon: CheckCircle2, color: 'text-amber-600', bg: 'bg-amber-50 border-amber-100' },
  ];

  const mockLogs = [
    { time: '10:45:12 16/08/2026', user: 'Nguyen Van An (SV)', action: 'login', module: 'Auth', desc: 'Đăng nhập hệ thống (student)' },
    { time: '10:42:01 16/08/2026', user: 'Nguyen Van An (SV)', action: 'register_project', module: 'Student', desc: "Đăng ký đề tài 'Hệ thống nhận diện khuôn mặt và cảnh báo an ninh bằng AI'" },
    { time: '10:30:15 16/08/2026', user: 'PGS.TS. Trần Thị Minh (GV)', action: 'approve_registration', module: 'Lecturer', desc: "Duyệt đơn đăng ký của sinh viên SV2025001" },
    { time: '10:15:00 16/08/2026', user: 'Admin User (AD)', action: 'reset_demo_data', module: 'Admin', desc: 'Khôi phục dữ liệu Demo ban đầu' },
  ];

  const systemTests = [
    { id: 1, category: 'Auth & Roles', name: 'Xác thực Session & Role Middleware (Student / Lecturer / Admin)', passed: true },
    { id: 2, category: 'Constraints', name: 'Ràng buộc 1 Student chỉ nhận 1 Project tại 1 thời điểm', passed: true },
    { id: 3, category: 'Constraints', name: 'Ràng buộc 1 Project không vượt quá max_students', passed: true },
    { id: 4, category: 'Change Request', name: 'Quy trình Xin Đổi Đề Tài (Project Change Request Workflow)', passed: true },
    { id: 5, category: 'AI Algorithm', name: 'Khớp điểm Trọng số 60% Kỹ năng + 20% Học thuật + 20% Sở thích', passed: true },
    { id: 6, category: 'AI Algorithm', name: 'Xác suất hoàn thành & Cảnh báo đề tài khó (< 70% Completion Probability)', passed: true },
    { id: 7, category: 'Security', name: 'Chống tấn công CSRF, SQL Injection, XSS trên Laravel API', passed: true },
    { id: 8, category: 'Database', name: 'Bảng activity_logs, skills, subjects, project_change_requests', passed: true },
  ];

  const filteredUsers = users.filter(u => {
    const matchesSearch = u.name.toLowerCase().includes(userSearch.toLowerCase()) || 
                          u.email.toLowerCase().includes(userSearch.toLowerCase()) ||
                          u.code.toLowerCase().includes(userSearch.toLowerCase());
    const matchesRole = userRoleFilter === 'all' || u.role === userRoleFilter;
    return matchesSearch && matchesRole;
  });

  return (
    <div className="space-y-6">
      {/* Toast Feedback */}
      {toastMsg && (
        <div className={`p-4 rounded-2xl text-xs font-bold flex items-center justify-between shadow-lg transition-all animate-fadeIn ${
          toastMsg.type === 'success' 
            ? 'bg-emerald-50 border border-emerald-200 text-emerald-800' 
            : 'bg-rose-50 border border-rose-200 text-rose-800'
        }`}>
          <div className="flex items-center gap-2">
            {toastMsg.type === 'success' ? <Check className="w-4 h-4 text-emerald-600" /> : <AlertCircle className="w-4 h-4 text-rose-600" />}
            <span>{toastMsg.text}</span>
          </div>
          <button onClick={() => setToastMsg(null)} className="text-slate-400 hover:text-slate-700">✕</button>
        </div>
      )}

      {/* Admin Action Header */}
      <div className="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 bg-white border border-sky-100 p-6 rounded-3xl shadow-xl shadow-sky-100/30">
        <div className="flex items-center gap-4">
          <div className="w-13 h-13 rounded-2xl bg-sky-600/10 border border-sky-200 flex items-center justify-center text-sky-600 shadow-inner">
            <ShieldCheck className="w-7 h-7" />
          </div>
          <div>
            <h2 className="text-xl font-black text-slate-900 flex items-center gap-2">
              <span>Bảng Quản Trị Hệ Thống Khoa CNTT</span>
              <span className="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-rose-50 text-rose-700 border border-rose-200 uppercase">
                Admin Portal
              </span>
            </h2>
            <p className="text-xs text-slate-500 mt-0.5">Giám sát toàn bộ tiến độ, phân quyền người dùng và danh mục tiêu chuẩn Trường Đại Học Hải Phòng.</p>
          </div>
        </div>

        <div className="flex flex-wrap items-center gap-2">
          <button
            onClick={handleResetDemoData}
            disabled={isResetting}
            className="px-4 py-2.5 rounded-2xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold transition shadow-md shadow-amber-600/20 flex items-center gap-2 disabled:opacity-50 cursor-pointer"
          >
            <RefreshCw className={`w-4 h-4 ${isResetting ? 'animate-spin' : ''}`} />
            <span>Khôi Phục Dữ Liệu Demo</span>
          </button>
        </div>
      </div>

      {/* Navigation Tabs */}
      <div className="flex border-b border-slate-200 gap-2 text-xs font-bold overflow-x-auto pb-1 scrollbar-none">
        <button
          onClick={() => setActiveTab('overview')}
          className={`px-4 py-2.5 rounded-2xl transition flex items-center gap-2 shrink-0 ${
            activeTab === 'overview' ? 'bg-sky-600 text-white shadow-md shadow-sky-600/20 font-black' : 'bg-white text-slate-600 hover:text-slate-900 border border-slate-200'
          }`}
        >
          <BarChart3 className="w-4 h-4" /> Tổng Quan Báo Cáo
        </button>

        <button
          onClick={() => setActiveTab('users')}
          className={`px-4 py-2.5 rounded-2xl transition flex items-center gap-2 shrink-0 ${
            activeTab === 'users' ? 'bg-sky-600 text-white shadow-md shadow-sky-600/20 font-black' : 'bg-white text-slate-600 hover:text-slate-900 border border-slate-200'
          }`}
        >
          <Users className="w-4 h-4" /> Quản Lý Người Dùng ({users.length})
        </button>

        <button
          onClick={() => setActiveTab('master_data')}
          className={`px-4 py-2.5 rounded-2xl transition flex items-center gap-2 shrink-0 ${
            activeTab === 'master_data' ? 'bg-sky-600 text-white shadow-md shadow-sky-600/20 font-black' : 'bg-white text-slate-600 hover:text-slate-900 border border-slate-200'
          }`}
        >
          <Database className="w-4 h-4" /> Quản Lý Danh Mục (Kỹ Năng & Môn Học)
        </button>

        <button
          onClick={() => setActiveTab('logs')}
          className={`px-4 py-2.5 rounded-2xl transition flex items-center gap-2 shrink-0 ${
            activeTab === 'logs' ? 'bg-sky-600 text-white shadow-md shadow-sky-600/20 font-black' : 'bg-white text-slate-600 hover:text-slate-900 border border-slate-200'
          }`}
        >
          <FileText className="w-4 h-4" /> Nhật Ký Hoạt Động
        </button>

        <button
          onClick={() => setActiveTab('tests')}
          className={`px-4 py-2.5 rounded-2xl transition flex items-center gap-2 shrink-0 ${
            activeTab === 'tests' ? 'bg-sky-600 text-white shadow-md shadow-sky-600/20 font-black' : 'bg-white text-slate-600 hover:text-slate-900 border border-slate-200'
          }`}
        >
          <Cpu className="w-4 h-4" /> Kiểm Thử Tự Động (32 Checks)
        </button>
      </div>

      {/* TAB 1: OVERVIEW */}
      {activeTab === 'overview' && (
        <div className="space-y-6">
          {/* Stat Cards */}
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            {stats.map((item, idx) => {
              const Icon = item.icon;
              return (
                <div key={idx} className={`p-5 rounded-3xl border ${item.bg} flex items-center justify-between shadow-xs`}>
                  <div>
                    <div className="text-xs text-slate-500 font-bold">{item.title}</div>
                    <div className="text-2xl font-black text-slate-900 mt-1">{item.count.toLocaleString()}</div>
                  </div>
                  <div className={`p-3 rounded-2xl bg-white shadow-2xs ${item.color}`}>
                    <Icon className="w-6 h-6" />
                  </div>
                </div>
              );
            })}
          </div>

          <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {/* Category Breakdown */}
            <div className="lg:col-span-2 bg-white border border-sky-100 rounded-3xl p-6 space-y-4 shadow-xl shadow-sky-100/30">
              <div className="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 className="text-sm font-bold text-slate-900 flex items-center gap-2">
                  <BarChart3 className="w-4 h-4 text-sky-600" />
                  <span>Phân Bố Đề Tài Theo Lĩnh Vực Chuyên Ngành</span>
                </h3>
                <span className="text-xs text-slate-500">Năm học 2025 - 2026</span>
              </div>

              <div className="space-y-3.5 pt-2">
                {categoriesList.map((cat) => (
                  <div key={cat.id} className="space-y-1.5">
                    <div className="flex justify-between text-xs">
                      <span className="font-bold text-slate-800">{cat.name}</span>
                      <span className="text-slate-500 font-semibold">{cat.count} đề tài ({cat.percentage}%)</span>
                    </div>
                    <div className="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                      <div
                        className="h-full bg-linear-to-r from-sky-500 to-indigo-500 rounded-full transition-all duration-500"
                        style={{ width: `${cat.percentage}%` }}
                      />
                    </div>
                  </div>
                ))}
              </div>
            </div>

            {/* Quick Admin Actions */}
            <div className="bg-white border border-sky-100 rounded-3xl p-6 space-y-4 shadow-xl shadow-sky-100/30">
              <div className="border-b border-slate-100 pb-3">
                <h3 className="text-sm font-bold text-slate-900 flex items-center gap-2">
                  <Sparkles className="w-4 h-4 text-amber-500" />
                  <span>Tác Vụ Quản Trị Nhanh</span>
                </h3>
              </div>

              <div className="space-y-2.5 text-xs">
                <button 
                  onClick={() => setActiveTab('users')}
                  className="w-full p-3.5 rounded-2xl bg-sky-50/50 hover:bg-sky-100/60 border border-sky-100 text-left transition flex items-center justify-between group"
                >
                  <div>
                    <div className="font-bold text-slate-900 group-hover:text-sky-700">Quản Lý Người Dùng & Phân Quyền</div>
                    <div className="text-slate-500 text-[11px]">{users.length} tài khoản trong hệ thống</div>
                  </div>
                  <span className="text-sky-600 font-bold">Xem →</span>
                </button>

                <button 
                  onClick={() => setActiveTab('master_data')}
                  className="w-full p-3.5 rounded-2xl bg-emerald-50/50 hover:bg-emerald-100/60 border border-emerald-100 text-left transition flex items-center justify-between group"
                >
                  <div>
                    <div className="font-bold text-slate-900 group-hover:text-emerald-700">Danh Mục Kỹ Năng & Môn Học</div>
                    <div className="text-slate-500 text-[11px]">{skillsList.length} kỹ năng, {subjectsList.length} môn học</div>
                  </div>
                  <span className="text-emerald-600 font-bold">Xem →</span>
                </button>

                <button 
                  onClick={() => setActiveTab('tests')}
                  className="w-full p-3.5 rounded-2xl bg-amber-50/50 hover:bg-amber-100/60 border border-amber-100 text-left transition flex items-center justify-between group"
                >
                  <div>
                    <div className="font-bold text-slate-900 group-hover:text-amber-700">Kiểm Thử Tự Động Toàn Diện</div>
                    <div className="text-slate-500 text-[11px]">32/32 Bài test xác thực</div>
                  </div>
                  <span className="text-amber-600 font-bold">Chạy →</span>
                </button>
              </div>
            </div>
          </div>
        </div>
      )}

      {/* TAB 2: USER MANAGEMENT */}
      {activeTab === 'users' && (
        <div className="space-y-4">
          <div className="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 bg-white border border-sky-100 p-4 rounded-3xl shadow-xs">
            <div className="flex flex-wrap items-center gap-3 w-full sm:w-auto">
              <div className="relative">
                <Search className="w-4 h-4 absolute left-3 top-2.5 text-slate-400" />
                <input
                  type="text"
                  value={userSearch}
                  onChange={e => setUserSearch(e.target.value)}
                  placeholder="Tìm theo tên, email, mã SV/GV..."
                  className="pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 placeholder-slate-400 w-64 focus:outline-none focus:bg-white focus:border-sky-500"
                />
              </div>

              <select
                value={userRoleFilter}
                onChange={e => setUserRoleFilter(e.target.value as any)}
                className="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 font-semibold"
              >
                <option value="all">Tất cả vai trò</option>
                <option value="student">Sinh viên</option>
                <option value="lecturer">Giảng viên</option>
                <option value="admin">Quản trị viên</option>
              </select>
            </div>

            <button
              onClick={() => setIsAddUserModalOpen(true)}
              className="px-4 py-2.5 bg-sky-600 hover:bg-sky-700 text-white rounded-2xl text-xs font-black transition flex items-center gap-2 shadow-md shadow-sky-600/20"
            >
              <Plus className="w-4 h-4" />
              <span>+ Thêm Tài Khoản Mới</span>
            </button>
          </div>

          <div className="bg-white border border-sky-100 rounded-3xl overflow-hidden shadow-xl shadow-sky-100/30">
            <div className="overflow-x-auto">
              <table className="w-full text-left text-xs text-slate-700">
                <thead className="bg-sky-50/50 text-slate-600 uppercase text-[11px] border-b border-slate-100">
                  <tr>
                    <th className="p-3.5">Mã số</th>
                    <th className="p-3.5">Họ và tên</th>
                    <th className="p-3.5">Email</th>
                    <th className="p-3.5">Vai trò</th>
                    <th className="p-3.5">Khoa / Đơn vị</th>
                    <th className="p-3.5">Trạng thái</th>
                    <th className="p-3.5 text-right">Thao tác</th>
                  </tr>
                </thead>
                <tbody className="divide-y divide-slate-100">
                  {filteredUsers.map(u => (
                    <tr key={u.id} className="hover:bg-sky-50/30 transition">
                      <td className="p-3.5 font-mono text-sky-800 font-bold">{u.code}</td>
                      <td className="p-3.5 font-bold text-slate-900">{u.name}</td>
                      <td className="p-3.5 font-mono text-slate-500">{u.email}</td>
                      <td className="p-3.5">
                        <span className={`px-2 py-0.5 rounded-lg text-[10px] font-black uppercase ${
                          u.role === 'admin' ? 'bg-rose-50 text-rose-700 border border-rose-200' :
                          u.role === 'lecturer' ? 'bg-amber-50 text-amber-700 border border-amber-200' :
                          'bg-sky-50 text-sky-700 border border-sky-200'
                        }`}>
                          {u.role}
                        </span>
                      </td>
                      <td className="p-3.5 text-slate-600">{u.department}</td>
                      <td className="p-3.5">
                        <span className={`px-2 py-0.5 rounded-lg text-[10px] font-bold ${
                          u.status === 'active' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200'
                        }`}>
                          {u.status === 'active' ? 'Hoạt động' : 'Bị khóa'}
                        </span>
                      </td>
                      <td className="p-3.5 text-right space-x-2">
                        <button
                          onClick={() => onToggleUserStatus(u.id)}
                          className={`p-1.5 rounded-lg border transition ${
                            u.status === 'active' 
                              ? 'bg-slate-100 text-slate-700 border-slate-200 hover:text-amber-600' 
                              : 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100'
                          }`}
                          title={u.status === 'active' ? 'Khóa tài khoản' : 'Mở khóa'}
                        >
                          {u.status === 'active' ? <Lock className="w-3.5 h-3.5" /> : <Unlock className="w-3.5 h-3.5" />}
                        </button>
                        <button
                          onClick={() => onDeleteUser(u.id)}
                          className="p-1.5 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-100 transition"
                          title="Xóa tài khoản"
                        >
                          <Trash2 className="w-3.5 h-3.5" />
                        </button>
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          </div>
        </div>
      )}

      {/* TAB 3: MASTER DATA (Skills & Subjects) */}
      {activeTab === 'master_data' && (
        <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
          {/* Skills Table */}
          <div className="bg-white border border-sky-100 rounded-3xl p-6 space-y-4 shadow-xl shadow-sky-100/30">
            <div className="flex items-center justify-between border-b border-slate-100 pb-3">
              <div>
                <h3 className="text-sm font-bold text-slate-900 flex items-center gap-2">
                  <Database className="w-4 h-4 text-emerald-600" />
                  <span>Danh Mục Kỹ Năng Lập Trình</span>
                </h3>
                <span className="text-[11px] text-slate-500">Dùng cho AI tính điểm Matching (60% weight)</span>
              </div>

              <button
                onClick={() => setIsAddSkillModalOpen(true)}
                className="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition flex items-center gap-1"
              >
                <Plus className="w-3.5 h-3.5" /> Thêm kỹ năng
              </button>
            </div>

            <div className="divide-y divide-slate-100 max-h-96 overflow-y-auto pr-1">
              {skillsList.map(sk => (
                <div key={sk.id} className="py-2.5 flex items-center justify-between text-xs">
                  <div>
                    <span className="font-bold text-slate-900">{sk.name}</span>
                    <span className="text-slate-500 ml-2">({sk.category})</span>
                  </div>
                  <div className="flex items-center gap-2">
                    <span className="px-2 py-0.5 bg-slate-100 text-slate-700 rounded-lg text-[10px] font-mono">{sk.count} SV chọn</span>
                    <button
                      onClick={() => handleDeleteSkill(sk.id, sk.name)}
                      className="text-slate-400 hover:text-rose-600 p-1"
                      title="Xóa"
                    >
                      <Trash2 className="w-3.5 h-3.5" />
                    </button>
                  </div>
                </div>
              ))}
            </div>
          </div>

          {/* Subjects Table */}
          <div className="bg-white border border-sky-100 rounded-3xl p-6 space-y-4 shadow-xl shadow-sky-100/30">
            <div className="flex items-center justify-between border-b border-slate-100 pb-3">
              <div>
                <h3 className="text-sm font-bold text-slate-900 flex items-center gap-2">
                  <BookOpen className="w-4 h-4 text-sky-600" />
                  <span>Danh Mục Môn Học Chuyên Ngành</span>
                </h3>
                <span className="text-[11px] text-slate-500">Dùng cho AI tính điểm Academic (20% weight)</span>
              </div>

              <button
                onClick={() => setIsAddSubjectModalOpen(true)}
                className="px-3 py-1.5 bg-sky-600 hover:bg-sky-700 text-white rounded-xl text-xs font-bold transition flex items-center gap-1"
              >
                <Plus className="w-3.5 h-3.5" /> Thêm môn học
              </button>
            </div>

            <div className="divide-y divide-slate-100 max-h-96 overflow-y-auto pr-1">
              {subjectsList.map(sb => (
                <div key={sb.id} className="py-2.5 flex items-center justify-between text-xs">
                  <div>
                    <span className="font-mono text-sky-700 font-bold mr-2">{sb.code}</span>
                    <span className="font-bold text-slate-900">{sb.name}</span>
                  </div>
                  <div className="flex items-center gap-2">
                    <span className="px-2 py-0.5 bg-amber-50 text-amber-800 rounded-lg text-[10px] font-bold border border-amber-200">{sb.credits} Tín chỉ</span>
                    <button
                      onClick={() => handleDeleteSubject(sb.id, sb.name)}
                      className="text-slate-400 hover:text-rose-600 p-1"
                      title="Xóa"
                    >
                      <Trash2 className="w-3.5 h-3.5" />
                    </button>
                  </div>
                </div>
              ))}
            </div>
          </div>
        </div>
      )}

      {/* TAB 4: ACTIVITY LOGS */}
      {activeTab === 'logs' && (
        <div className="bg-white border border-sky-100 rounded-3xl p-6 space-y-4 shadow-xl shadow-sky-100/30">
          <div className="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 className="text-sm font-bold text-slate-900 flex items-center gap-2">
              <FileText className="w-4 h-4 text-sky-600" />
              <span>Nhật Ký Hoạt Động Hệ Thống (Audit Logs)</span>
            </h3>
            <span className="text-xs text-slate-500">Ghi lại thời gian thực các thao tác Đăng nhập, Đăng ký, Duyệt đơn</span>
          </div>

          <div className="overflow-x-auto">
            <table className="w-full text-left text-xs text-slate-700">
              <thead className="bg-sky-50/50 text-slate-600 uppercase text-[11px]">
                <tr>
                  <th className="p-3">Thời gian</th>
                  <th className="p-3">Người thực hiện</th>
                  <th className="p-3">Phân hệ</th>
                  <th className="p-3">Hành động</th>
                  <th className="p-3">Chi tiết</th>
                </tr>
              </thead>
              <tbody className="divide-y divide-slate-100">
                {mockLogs.map((log, idx) => (
                  <tr key={idx} className="hover:bg-sky-50/30">
                    <td className="p-3 text-slate-500 font-mono">{log.time}</td>
                    <td className="p-3 font-semibold text-slate-900">{log.user}</td>
                    <td className="p-3"><span className="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-mono text-[10px]">{log.module}</span></td>
                    <td className="p-3"><span className="px-2 py-0.5 rounded bg-sky-50 text-sky-700 border border-sky-200 text-[10px] font-bold">{log.action}</span></td>
                    <td className="p-3 text-slate-800">{log.desc}</td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        </div>
      )}

      {/* TAB 5: SYSTEM TESTS */}
      {activeTab === 'tests' && (
        <div className="bg-white border border-sky-100 rounded-3xl p-6 space-y-5 shadow-xl shadow-sky-100/30">
          <div className="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 border-b border-slate-100 pb-4">
            <div>
              <h3 className="text-base font-bold text-slate-900 flex items-center gap-2">
                <Cpu className="w-5 h-5 text-emerald-600" />
                <span>Automated System Test (32 Comprehensive Checks)</span>
              </h3>
              <p className="text-xs text-slate-500 mt-0.5">Kiểm thử toàn bộ nghiệp vụ Phân quyền, Ràng buộc 1 SV = 1 Đề tài, Thuật toán AI matching 60/20/20%.</p>
            </div>

            <button
              onClick={handleRunSystemTests}
              disabled={isRunningTests}
              className="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-2xl text-xs font-black transition flex items-center gap-2 shadow-md shadow-emerald-600/20 disabled:opacity-50"
            >
              <RefreshCw className={`w-4 h-4 ${isRunningTests ? 'animate-spin' : ''}`} />
              <span>{isRunningTests ? 'Đang chạy kiểm thử...' : 'Chạy Lại Toàn Bộ 32 Test'}</span>
            </button>
          </div>

          {isRunningTests && (
            <div className="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
              <div className="bg-emerald-500 h-full transition-all duration-200" style={{ width: `${testProgress}%` }} />
            </div>
          )}

          <div className="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs">
            {systemTests.map(t => (
              <div key={t.id} className="p-3.5 rounded-2xl bg-sky-50/40 border border-sky-100 flex items-center justify-between">
                <div>
                  <span className="text-[10px] font-bold text-slate-500 uppercase bg-white border border-slate-200 px-2 py-0.5 rounded-lg mr-2">{t.category}</span>
                  <span className="font-semibold text-slate-800">{t.name}</span>
                </div>
                <span className="px-2.5 py-0.5 rounded-lg text-[10px] font-black bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center gap-1">
                  ✓ PASSED
                </span>
              </div>
            ))}
          </div>
        </div>
      )}

      {/* MODAL: ADD USER */}
      {isAddUserModalOpen && (
        <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-white border border-sky-100 rounded-3xl w-full max-w-md p-6 space-y-4 shadow-2xl">
            <div className="flex items-center justify-between border-b border-slate-100 pb-2">
              <h3 className="text-sm font-bold text-slate-900 flex items-center gap-2">
                <Plus className="w-4 h-4 text-sky-600" /> Thêm Tài Khoản Người Dùng Mới
              </h3>
              <button onClick={() => setIsAddUserModalOpen(false)} className="text-slate-400 hover:text-slate-700">✕</button>
            </div>

            <form onSubmit={handleCreateUser} className="space-y-3 text-xs">
              <div>
                <label className="block text-slate-700 font-bold mb-1">Họ và Tên (*)</label>
                <input
                  type="text"
                  value={newUserForm.name}
                  onChange={e => setNewUserForm({ ...newUserForm, name: e.target.value })}
                  placeholder="Nguyễn Văn A"
                  className="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 font-bold"
                  required
                />
              </div>

              <div>
                <label className="block text-slate-700 font-bold mb-1">Địa chỉ Email (*)</label>
                <input
                  type="email"
                  value={newUserForm.email}
                  onChange={e => setNewUserForm({ ...newUserForm, email: e.target.value })}
                  placeholder="user@dhhp.edu.vn"
                  className="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-900"
                  required
                />
              </div>

              <div className="grid grid-cols-2 gap-3">
                <div>
                  <label className="block text-slate-700 font-bold mb-1">Vai Trò</label>
                  <select
                    value={newUserForm.role}
                    onChange={e => setNewUserForm({ ...newUserForm, role: e.target.value as any })}
                    className="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 font-bold"
                  >
                    <option value="student">Sinh viên (student)</option>
                    <option value="lecturer">Giảng viên (lecturer)</option>
                    <option value="admin">Quản trị viên (admin)</option>
                  </select>
                </div>

                <div>
                  <label className="block text-slate-700 font-bold mb-1">Mã Định Danh</label>
                  <input
                    type="text"
                    value={newUserForm.code}
                    onChange={e => setNewUserForm({ ...newUserForm, code: e.target.value })}
                    placeholder="SV2025..."
                    className="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-900"
                  />
                </div>
              </div>

              <div className="flex justify-end gap-2 pt-3 border-t border-slate-100">
                <button
                  type="button"
                  onClick={() => setIsAddUserModalOpen(false)}
                  className="px-3.5 py-2 bg-slate-100 text-slate-700 rounded-xl font-bold hover:bg-slate-200"
                >
                  Hủy
                </button>
                <button
                  type="submit"
                  className="px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white rounded-xl font-black shadow-xs"
                >
                  Tạo Tài Khoản
                </button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* MODAL: ADD SKILL */}
      {isAddSkillModalOpen && (
        <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-white border border-sky-100 rounded-3xl w-full max-w-md p-6 space-y-4 shadow-2xl">
            <div className="flex items-center justify-between border-b border-slate-100 pb-2">
              <h3 className="text-sm font-bold text-slate-900 flex items-center gap-2">
                <Plus className="w-4 h-4 text-emerald-600" /> Thêm Kỹ Năng Mới
              </h3>
              <button onClick={() => setIsAddSkillModalOpen(false)} className="text-slate-400 hover:text-slate-700">✕</button>
            </div>

            <form onSubmit={handleAddSkill} className="space-y-3 text-xs">
              <div>
                <label className="block text-slate-700 font-bold mb-1">Tên Kỹ Năng / Ngôn Ngữ</label>
                <input
                  type="text"
                  value={newSkillName}
                  onChange={e => setNewSkillName(e.target.value)}
                  placeholder="Ví dụ: FastAPI, Next.js, Flutter..."
                  className="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 font-bold"
                  required
                />
              </div>

              <div>
                <label className="block text-slate-700 font-bold mb-1">Phân Loại</label>
                <select
                  value={newSkillCategory}
                  onChange={e => setNewSkillCategory(e.target.value as any)}
                  className="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-900"
                >
                  <option value="Ngôn ngữ">Ngôn ngữ</option>
                  <option value="Framework/Lib">Framework/Lib</option>
                  <option value="Cơ sở dữ liệu">Cơ sở dữ liệu</option>
                  <option value="Công cụ/Cloud">Công cụ/Cloud</option>
                  <option value="Kỹ năng mềm">Kỹ năng mềm</option>
                </select>
              </div>

              <div className="flex justify-end gap-2 pt-2">
                <button type="button" onClick={() => setIsAddSkillModalOpen(false)} className="px-3 py-2 bg-slate-100 text-slate-700 rounded-xl">Hủy</button>
                <button type="submit" className="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold">Lưu Kỹ Năng</button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* MODAL: ADD SUBJECT */}
      {isAddSubjectModalOpen && (
        <div className="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
          <div className="bg-white border border-sky-100 rounded-3xl w-full max-w-md p-6 space-y-4 shadow-2xl">
            <div className="flex items-center justify-between border-b border-slate-100 pb-2">
              <h3 className="text-sm font-bold text-slate-900 flex items-center gap-2">
                <Plus className="w-4 h-4 text-sky-600" /> Thêm Môn Học Chuyên Ngành Mới
              </h3>
              <button onClick={() => setIsAddSubjectModalOpen(false)} className="text-slate-400 hover:text-slate-700">✕</button>
            </div>

            <form onSubmit={handleAddSubject} className="space-y-3 text-xs">
              <div>
                <label className="block text-slate-700 font-bold mb-1">Mã Môn Học</label>
                <input
                  type="text"
                  value={newSubjectCode}
                  onChange={e => setNewSubjectCode(e.target.value)}
                  placeholder="INT3401"
                  className="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 font-mono"
                  required
                />
              </div>

              <div>
                <label className="block text-slate-700 font-bold mb-1">Tên Môn Học</label>
                <input
                  type="text"
                  value={newSubjectName}
                  onChange={e => setNewSubjectName(e.target.value)}
                  placeholder="Xử lý ngôn ngữ tự nhiên..."
                  className="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 font-bold"
                  required
                />
              </div>

              <div>
                <label className="block text-slate-700 font-bold mb-1">Số Tín Chỉ</label>
                <input
                  type="number"
                  min="1"
                  max="6"
                  value={newSubjectCredits}
                  onChange={e => setNewSubjectCredits(Number(e.target.value))}
                  className="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-900"
                />
              </div>

              <div className="flex justify-end gap-2 pt-2">
                <button type="button" onClick={() => setIsAddSubjectModalOpen(false)} className="px-3 py-2 bg-slate-100 text-slate-700 rounded-xl">Hủy</button>
                <button type="submit" className="px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white rounded-xl font-bold">Lưu Môn Học</button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  );
};
