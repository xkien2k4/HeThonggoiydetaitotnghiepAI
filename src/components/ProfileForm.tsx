import React, { useState } from 'react';
import {
  User,
  GraduationCap,
  Code2,
  BookOpen,
  Target,
  Sparkles,
  Plus,
  X,
  Check,
  ChevronRight,
  Brain
} from 'lucide-react';
import { StudentProfile, StudentSkill, CourseGrade, SkillLevel } from '../types';
import { PRESET_PROFILES } from '../data/presets';

interface ProfileFormProps {
  initialProfile: StudentProfile;
  onSubmit: (profile: StudentProfile) => void;
  isLoading: boolean;
}

const COMMON_INTERESTS = [
  'Trí tuệ nhân tạo (AI)',
  'Xử lý hình ảnh (Computer Vision)',
  'Xử lý ngôn ngữ tự nhiên (NLP)',
  'Lập trình Web Fullstack',
  'Thương mại điện tử & Fintech',
  'Lập trình Di động (Mobile App)',
  'Internet of Things (IoT) & Smart Home',
  'An toàn thông tin & Cybersecurity',
  'Hệ thống gợi ý (Recommender System)',
  'Y tế & Chăm sóc sức khỏe',
  'Giáo dục & EdTech',
  'Blockchain & Web3'
];

export const ProfileForm: React.FC<ProfileFormProps> = ({ initialProfile, onSubmit, isLoading }) => {
  const [profile, setProfile] = useState<StudentProfile>(initialProfile);

  // New Skill inputs
  const [newSkillName, setNewSkillName] = useState('');
  const [newSkillCategory, setNewSkillCategory] = useState<StudentSkill['category']>('Framework/Lib');
  const [newSkillLevel, setNewSkillLevel] = useState<SkillLevel>('Khá');

  // New Grade inputs
  const [newCourseName, setNewCourseName] = useState('');
  const [newCourseCode, setNewCourseCode] = useState('');
  const [newCourseGrade, setNewCourseGrade] = useState<number>(3.5);
  const [newCourseCategory, setNewCourseCategory] = useState<CourseGrade['category']>('Chuyên ngành');

  // Handlers
  const handleLoadPreset = (presetIndex: number) => {
    setProfile(PRESET_PROFILES[presetIndex].profile);
  };

  const handleAddSkill = () => {
    if (!newSkillName.trim()) return;
    setProfile(prev => ({
      ...prev,
      skills: [
        ...prev.skills,
        {
          name: newSkillName.trim(),
          category: newSkillCategory,
          level: newSkillLevel,
        },
      ],
    }));
    setNewSkillName('');
  };

  const handleRemoveSkill = (index: number) => {
    setProfile(prev => ({
      ...prev,
      skills: prev.skills.filter((_, i) => i !== index),
    }));
  };

  const handleToggleInterest = (interest: string) => {
    setProfile(prev => {
      const exists = prev.interests.includes(interest);
      if (exists) {
        return { ...prev, interests: prev.interests.filter(i => i !== interest) };
      } else {
        return { ...prev, interests: [...prev.interests, interest] };
      }
    });
  };

  const handleAddCourseGrade = () => {
    if (!newCourseName.trim()) return;
    setProfile(prev => ({
      ...prev,
      courseGrades: [
        ...prev.courseGrades,
        {
          code: newCourseCode.trim() || `CS${prev.courseGrades.length + 100}`,
          name: newCourseName.trim(),
          credits: 3,
          grade: Number(newCourseGrade),
          category: newCourseCategory,
        },
      ],
    }));
    setNewCourseName('');
    setNewCourseCode('');
  };

  const handleRemoveGrade = (index: number) => {
    setProfile(prev => ({
      ...prev,
      courseGrades: prev.courseGrades.filter((_, i) => i !== index),
    }));
  };

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    onSubmit(profile);
  };

  return (
    <div className="bg-white border border-sky-100 rounded-3xl p-6 sm:p-8 shadow-xl shadow-sky-100/30 text-slate-800">
      {/* Preset Banner */}
      <div className="mb-8 p-5 rounded-2xl bg-gradient-to-r from-sky-50 via-blue-50 to-indigo-50 border border-sky-100">
        <div className="flex items-center gap-2 mb-3">
          <Sparkles className="w-5 h-5 text-sky-600" />
          <h2 className="text-xs font-bold uppercase tracking-wider text-sky-900">
            Dùng thử hồ sơ sinh viên mẫu (Nhanh)
          </h2>
        </div>
        <div className="grid grid-cols-1 md:grid-cols-3 gap-3">
          {PRESET_PROFILES.map((p, idx) => (
            <button
              key={idx}
              type="button"
              onClick={() => handleLoadPreset(idx)}
              className="text-left p-3.5 rounded-xl bg-white hover:bg-sky-50/80 border border-sky-200/80 hover:border-sky-400 transition group shadow-2xs"
            >
              <div className="font-bold text-xs text-slate-900 group-hover:text-sky-700 flex items-center justify-between">
                <span>{p.label}</span>
                <ChevronRight className="w-3.5 h-3.5 text-slate-400 group-hover:text-sky-600 transition" />
              </div>
              <p className="text-[11px] text-slate-500 mt-1 line-clamp-1">{p.description}</p>
            </button>
          ))}
        </div>
      </div>

      <form onSubmit={handleSubmit} className="space-y-8">
        {/* Completion Progress Bar */}
        {(() => {
          let score = 0;
          if (profile.studentName && profile.studentCode) score += 20;
          if (profile.gpa > 0) score += 15;
          if (profile.skills.length > 0) score += 20;
          if (profile.interests.length > 0) score += 20;
          if (profile.courseGrades.length > 0) score += 15;
          if (profile.careerGoal) score += 10;
          const completionScore = Math.min(100, score);

          return (
            <div className="bg-sky-50/60 border border-sky-100 rounded-2xl p-4 space-y-2">
              <div className="flex items-center justify-between text-xs font-bold">
                <span className="text-slate-700">Mức độ hoàn thiện hồ sơ sinh viên:</span>
                <span className={completionScore >= 70 ? 'text-emerald-600 font-black' : 'text-amber-600 font-black'}>
                  {completionScore}% {completionScore >= 70 ? '(Đủ điều kiện Gợi ý AI)' : '(Cần bổ sung thêm thông tin)'}
                </span>
              </div>
              <div className="w-full h-2.5 bg-slate-200 rounded-full overflow-hidden">
                <div
                  className={`h-full transition-all duration-300 ${
                    completionScore >= 70
                      ? 'bg-gradient-to-r from-sky-500 to-emerald-500'
                      : 'bg-gradient-to-r from-amber-500 to-rose-500'
                  }`}
                  style={{ width: `${completionScore}%` }}
                />
              </div>
              {completionScore < 70 && (
                <p className="text-[11px] text-amber-700 mt-1">
                  ⚠️ Hồ sơ hiện đạt {completionScore}%. Vui lòng nhập thêm kỹ năng lập trình, điểm môn học hoặc chọn lĩnh vực quan tâm để AI gợi ý chính xác nhất.
                </p>
              )}
            </div>
          );
        })()}

        {/* Section 1: Thông tin cơ bản & GPA */}
        <div>
          <div className="flex items-center gap-2 mb-4 border-b border-slate-100 pb-2">
            <User className="w-5 h-5 text-sky-600" />
            <h3 className="text-base font-bold text-slate-900">1. Thông tin cá nhân & Học tập</h3>
          </div>

          <div className="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
            <div>
              <label className="block text-xs font-bold text-slate-700 mb-1">
                Họ và tên sinh viên *
              </label>
              <input
                type="text"
                value={profile.studentName}
                onChange={e => setProfile({ ...profile, studentName: e.target.value })}
                className="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-sky-500 font-semibold"
                required
              />
            </div>

            <div>
              <label className="block text-xs font-bold text-slate-700 mb-1">
                Ngành / Chuyên ngành *
              </label>
              <input
                type="text"
                value={profile.major}
                onChange={e => setProfile({ ...profile, major: e.target.value })}
                className="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-sky-500"
                required
              />
            </div>

            <div>
              <label className="block text-xs font-bold text-slate-700 mb-1">
                Điểm GPA tích lũy (Thang 4.0) *
              </label>
              <input
                type="number"
                step="0.01"
                min="0"
                max="4.0"
                value={profile.gpa}
                onChange={e => setProfile({ ...profile, gpa: parseFloat(e.target.value) || 0 })}
                className="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-sky-500 font-bold"
                required
              />
            </div>

            <div>
              <label className="block text-xs font-bold text-slate-700 mb-1">
                Xếp loại học lực
              </label>
              <select
                value={profile.academicStanding}
                onChange={e =>
                  setProfile({
                    ...profile,
                    academicStanding: e.target.value as StudentProfile['academicStanding'],
                  })
                }
                className="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-sky-500 font-semibold"
              >
                <option value="Xuất sắc">Xuất sắc</option>
                <option value="Giỏi">Giỏi</option>
                <option value="Khá">Khá</option>
                <option value="Trung bình khá">Trung bình khá</option>
                <option value="Trung bình">Trung bình</option>
              </select>
            </div>
          </div>
        </div>

        {/* Section 2: Kỹ năng chuyên môn */}
        <div>
          <div className="flex items-center justify-between mb-4 border-b border-slate-100 pb-2">
            <div className="flex items-center gap-2">
              <Code2 className="w-5 h-5 text-sky-600" />
              <h3 className="text-base font-bold text-slate-900">
                2. Kỹ năng lập trình & Công cụ hiện có ({profile.skills.length})
              </h3>
            </div>
          </div>

          {/* List of skills chips */}
          <div className="flex flex-wrap gap-2 mb-4 p-3 bg-sky-50/40 rounded-2xl border border-sky-100 min-h-[60px] items-center">
            {profile.skills.length === 0 ? (
              <span className="text-xs text-slate-400 italic">
                Chưa thêm kỹ năng nào. Vui lòng thêm kỹ năng phía dưới hoặc chọn sơ đồ mẫu.
              </span>
            ) : (
              profile.skills.map((skill, idx) => (
                <div
                  key={idx}
                  className="flex items-center gap-2 px-3 py-1.5 rounded-xl bg-white border border-sky-200 text-xs text-slate-800 shadow-2xs"
                >
                  <span className="font-bold text-slate-900">{skill.name}</span>
                  <span className="px-1.5 py-0.5 rounded text-[10px] font-bold bg-sky-100 text-sky-800 border border-sky-200">
                    {skill.level}
                  </span>
                  <button
                    type="button"
                    onClick={() => handleRemoveSkill(idx)}
                    className="text-slate-400 hover:text-red-500 transition ml-1"
                  >
                    <X className="w-3.5 h-3.5" />
                  </button>
                </div>
              ))
            )}
          </div>

          {/* Add skill form */}
          <div className="grid grid-cols-1 sm:grid-cols-12 gap-2 bg-slate-50 p-3 rounded-2xl border border-slate-200">
            <div className="sm:col-span-5">
              <input
                type="text"
                placeholder="Tên kỹ năng (ví dụ: React, PyTorch, Docker, Git...)"
                value={newSkillName}
                onChange={e => setNewSkillName(e.target.value)}
                onKeyDown={e => {
                  if (e.key === 'Enter') {
                    e.preventDefault();
                    handleAddSkill();
                  }
                }}
                className="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs text-slate-900 focus:outline-none focus:border-sky-500"
              />
            </div>
            <div className="sm:col-span-3">
              <select
                value={newSkillCategory}
                onChange={e => setNewSkillCategory(e.target.value as StudentSkill['category'])}
                className="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs text-slate-900 focus:outline-none focus:border-sky-500"
              >
                <option value="Ngôn ngữ">Ngôn ngữ</option>
                <option value="Framework/Lib">Framework / Thư viện</option>
                <option value="Cơ sở dữ liệu">Cơ sở dữ liệu</option>
                <option value="Công cụ/Cloud">Công cụ / Cloud</option>
                <option value="Kỹ năng mềm">Kỹ năng mềm</option>
              </select>
            </div>
            <div className="sm:col-span-2">
              <select
                value={newSkillLevel}
                onChange={e => setNewSkillLevel(e.target.value as SkillLevel)}
                className="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs text-slate-900 focus:outline-none focus:border-sky-500"
              >
                <option value="Cơ bản">Cơ bản</option>
                <option value="Khá">Khá</option>
                <option value="Giỏi">Giỏi</option>
                <option value="Chuyên sâu">Chuyên sâu</option>
              </select>
            </div>
            <div className="sm:col-span-2">
              <button
                type="button"
                onClick={handleAddSkill}
                className="w-full h-full flex items-center justify-center gap-1 bg-sky-600 hover:bg-sky-700 text-white font-bold text-xs rounded-xl transition py-2 shadow-xs"
              >
                <Plus className="w-3.5 h-3.5" /> Thêm
              </button>
            </div>
          </div>
        </div>

        {/* Section 3: Điểm số các môn chuyên ngành key */}
        <div>
          <div className="flex items-center gap-2 mb-4 border-b border-slate-100 pb-2">
            <BookOpen className="w-5 h-5 text-sky-600" />
            <h3 className="text-base font-bold text-slate-900">
              3. Điểm các môn học tiêu biểu / Đồ án môn học
            </h3>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 gap-3 mb-3">
            {profile.courseGrades.map((course, idx) => (
              <div
                key={idx}
                className="flex items-center justify-between p-3.5 bg-white rounded-2xl border border-sky-100 text-xs shadow-2xs"
              >
                <div>
                  <div className="font-bold text-slate-900">
                    {course.name} <span className="text-slate-400 font-normal">({course.code})</span>
                  </div>
                  <div className="text-[11px] text-slate-500 mt-0.5">Loại: {course.category}</div>
                </div>
                <div className="flex items-center gap-3">
                  <span className="px-2.5 py-0.5 rounded-lg font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    {course.grade} / 4.0
                  </span>
                  <button
                    type="button"
                    onClick={() => handleRemoveGrade(idx)}
                    className="text-slate-400 hover:text-red-500 transition"
                  >
                    <X className="w-3.5 h-3.5" />
                  </button>
                </div>
              </div>
            ))}
          </div>

          {/* Quick grade adder */}
          <div className="grid grid-cols-1 sm:grid-cols-12 gap-2 bg-slate-50 p-3 rounded-2xl border border-slate-200">
            <div className="sm:col-span-5">
              <input
                type="text"
                placeholder="Tên môn học (VD: Lập trình Web, Học máy...)"
                value={newCourseName}
                onChange={e => setNewCourseName(e.target.value)}
                className="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs text-slate-900 focus:outline-none focus:border-sky-500"
              />
            </div>
            <div className="sm:col-span-2">
              <input
                type="text"
                placeholder="Mã môn"
                value={newCourseCode}
                onChange={e => setNewCourseCode(e.target.value)}
                className="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs text-slate-900 focus:outline-none focus:border-sky-500"
              />
            </div>
            <div className="sm:col-span-3">
              <input
                type="number"
                step="0.1"
                min="0"
                max="4.0"
                placeholder="Điểm (0-4.0)"
                value={newCourseGrade}
                onChange={e => setNewCourseGrade(parseFloat(e.target.value) || 0)}
                className="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs text-slate-900 focus:outline-none focus:border-sky-500"
              />
            </div>
            <div className="sm:col-span-2">
              <button
                type="button"
                onClick={handleAddCourseGrade}
                className="w-full h-full flex items-center justify-center gap-1 bg-sky-600 hover:bg-sky-700 text-white font-bold text-xs rounded-xl transition py-2 shadow-xs"
              >
                <Plus className="w-3.5 h-3.5" /> Thêm môn
              </button>
            </div>
          </div>
        </div>

        {/* Section 4: Sở thích & Định hướng nghề nghiệp */}
        <div>
          <div className="flex items-center gap-2 mb-4 border-b border-slate-100 pb-2">
            <Target className="w-5 h-5 text-sky-600" />
            <h3 className="text-base font-bold text-slate-900">
              4. Lĩnh vực yêu thích & Định hướng mục tiêu
            </h3>
          </div>

          <div className="mb-4">
            <label className="block text-xs font-bold text-slate-700 mb-2">
              Chọn các lĩnh vực/bài toán bạn quan tâm yêu thích (chọn 1 hoặc nhiều):
            </label>
            <div className="flex flex-wrap gap-2">
              {COMMON_INTERESTS.map((item, idx) => {
                const selected = profile.interests.includes(item);
                return (
                  <button
                    key={idx}
                    type="button"
                    onClick={() => handleToggleInterest(item)}
                    className={`flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold transition border ${
                      selected
                        ? 'bg-sky-600 text-white border-sky-600 shadow-xs'
                        : 'bg-white text-slate-700 border-slate-200 hover:border-sky-300 hover:bg-sky-50/50'
                    }`}
                  >
                    {selected && <Check className="w-3.5 h-3.5 text-white" />}
                    <span>{item}</span>
                  </button>
                );
              })}
            </div>
          </div>

          <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
              <label className="block text-xs font-bold text-slate-700 mb-1">
                Mục tiêu nghề nghiệp sau tốt nghiệp
              </label>
              <select
                value={profile.careerGoal}
                onChange={e =>
                  setProfile({
                    ...profile,
                    careerGoal: e.target.value as StudentProfile['careerGoal'],
                  })
                }
                className="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-sky-500 font-semibold"
              >
                <option value="Làm Doanh Nghiệp / Product">Làm Doanh Nghiệp / Product</option>
                <option value="Làm Outsource / Global">Làm Outsource / Global</option>
                <option value="Khởi Nghiệp / Startup">Khởi Nghiệp / Startup</option>
                <option value="Nghiên Cứu / Du Học">Nghiên Cứu / Du Học</option>
              </select>
            </div>

            <div>
              <label className="block text-xs font-bold text-slate-700 mb-1">
                Mức độ thử thách kỳ vọng
              </label>
              <select
                value={profile.targetDifficulty}
                onChange={e =>
                  setProfile({
                    ...profile,
                    targetDifficulty: e.target.value as StudentProfile['targetDifficulty'],
                  })
                }
                className="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-sky-500 font-semibold"
              >
                <option value="An toàn (Đảm bảo tốt nghiệp)">An toàn (Đảm bảo tốt nghiệp)</option>
                <option value="Cân bằng (Độ khó vừa phải)">Cân bằng (Độ khó vừa phải)</option>
                <option value="Thách thức (Nâng cao CV, sáng tạo)">Thách thức (Nâng cao CV, sáng tạo)</option>
              </select>
            </div>

            <div>
              <label className="block text-xs font-bold text-slate-700 mb-1">
                Thời gian làm đồ án dự kiến (Tháng)
              </label>
              <input
                type="number"
                min="2"
                max="12"
                value={profile.preferredTimeframeMonths}
                onChange={e =>
                  setProfile({
                    ...profile,
                    preferredTimeframeMonths: parseInt(e.target.value) || 4,
                  })
                }
                className="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-sky-500 font-semibold"
              />
            </div>
          </div>

          <div className="mt-4">
            <label className="block text-xs font-bold text-slate-700 mb-1">
              Ghi chú thêm (Nếu có)
            </label>
            <textarea
              rows={2}
              placeholder="VD: Muốn làm chung với bạn cùng nhóm, muốn tích hợp AI với đồ án thực tế công ty..."
              value={profile.additionalNotes || ''}
              onChange={e => setProfile({ ...profile, additionalNotes: e.target.value })}
              className="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-sky-500"
            />
          </div>
        </div>

        {/* Submit Action Button */}
        <div className="pt-2">
          <button
            type="submit"
            disabled={isLoading}
            className="w-full py-4 px-6 rounded-2xl font-black text-sm text-white bg-gradient-to-r from-sky-600 via-blue-600 to-indigo-600 hover:from-sky-700 hover:to-indigo-700 shadow-lg shadow-sky-600/25 transition flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer"
          >
            {isLoading ? (
              <>
                <Brain className="w-5 h-5 animate-spin text-white" />
                <span>AI đang phân tích hồ sơ & tổng hợp đề tài phù hợp...</span>
              </>
            ) : (
              <>
                <Sparkles className="w-5 h-5 text-amber-300" />
                <span>PHÂN TÍCH HỒ SƠ & GỢI Ý ĐỀ TÀI TỐT NGHIỆP BẰNG AI</span>
              </>
            )}
          </button>
        </div>
      </form>
    </div>
  );
};
