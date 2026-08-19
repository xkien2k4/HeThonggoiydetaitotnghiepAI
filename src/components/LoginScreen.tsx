import React, { useState } from 'react';
import { 
  GraduationCap, 
  Users, 
  Shield, 
  Lock, 
  Mail, 
  ArrowRight, 
  AlertCircle, 
  Building2,
  KeyRound
} from 'lucide-react';
import { AppLogo } from './AppLogo';

interface LoginScreenProps {
  onLoginSuccess: (user: { email: string; name: string; role: 'student' | 'lecturer' | 'admin' }) => void;
}

export const LoginScreen: React.FC<LoginScreenProps> = ({ onLoginSuccess }) => {
  const [email, setEmail] = useState('sinhvien@dhhp.edu.vn');
  const [password, setPassword] = useState('admin');
  const [errorMsg, setErrorMsg] = useState('');
  const [isRegisterMode, setIsRegisterMode] = useState(false);

  // Register Form State
  const [regName, setRegName] = useState('');
  const [regEmail, setRegEmail] = useState('');
  const [regPassword, setRegPassword] = useState('');
  const [regCode, setRegCode] = useState('');
  const [regMajor, setRegMajor] = useState('Công nghệ thông tin');

  const handleStandardLogin = (e: React.FormEvent) => {
    e.preventDefault();
    setErrorMsg('');

    const cleanEmail = email.trim().toLowerCase();
    const cleanPass = password.trim();

    if (!cleanEmail || !cleanPass) {
      setErrorMsg('Vui lòng nhập đầy đủ Tài khoản Email và Mật khẩu.');
      return;
    }

    // 1. Check Admin Account: admin@dhhp.edu.vn / admin
    if (cleanEmail === 'admin@dhhp.edu.vn' || cleanEmail === 'admin' || cleanEmail === 'admin@example.com') {
      if (cleanPass !== 'admin' && cleanPass !== '123456') {
        setErrorMsg('Mật khẩu Quản trị viên không đúng! (Mật khẩu mặc định: admin)');
        return;
      }
      onLoginSuccess({
        email: 'admin@dhhp.edu.vn',
        name: 'Quản Trị Viên Khoa CNTT',
        role: 'admin',
      });
      return;
    }

    // 2. Check Lecturer Account: giangvien@dhhp.edu.vn / admin or 123456
    if (
      cleanEmail === 'giangvien@dhhp.edu.vn' || 
      cleanEmail === 'gv@dhhp.edu.vn' || 
      cleanEmail === 'lecture@example.com' ||
      cleanEmail.includes('lecture') || 
      cleanEmail.includes('giangvien')
    ) {
      if (cleanPass !== 'admin' && cleanPass !== '123456') {
        setErrorMsg('Mật khẩu Giảng viên không đúng! (Mật khẩu mặc định: admin hoặc 123456)');
        return;
      }
      onLoginSuccess({
        email: cleanEmail.includes('@') ? cleanEmail : 'giangvien@dhhp.edu.vn',
        name: 'PGS.TS. Trần Thị Minh',
        role: 'lecturer',
      });
      return;
    }

    // 3. Check Student Account: sinhvien@dhhp.edu.vn or student / others
    if (
      cleanEmail === 'sinhvien@dhhp.edu.vn' || 
      cleanEmail === 'sv@dhhp.edu.vn' || 
      cleanEmail === 'student@example.com' ||
      cleanEmail.includes('student') ||
      cleanEmail.includes('sinhvien') ||
      cleanEmail.includes('@')
    ) {
      if (cleanPass.length < 3) {
        setErrorMsg('Mật khẩu tối thiểu 3 ký tự.');
        return;
      }
      onLoginSuccess({
        email: cleanEmail,
        name: cleanEmail === 'sinhvien@dhhp.edu.vn' || cleanEmail === 'student@example.com' 
          ? 'Sinh viên Nguyễn Văn An' 
          : `Sinh viên (${cleanEmail.split('@')[0]})`,
        role: 'student',
      });
      return;
    }

    setErrorMsg('Tài khoản hoặc mật khẩu không hợp lệ. Vui lòng kiểm tra lại!');
  };

  const handleRegisterSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    setErrorMsg('');

    if (!regName.trim() || !regEmail.trim() || !regPassword.trim()) {
      setErrorMsg('Vui lòng điền đầy đủ Họ tên, Email và Mật khẩu.');
      return;
    }

    onLoginSuccess({
      email: regEmail.trim().toLowerCase(),
      name: regName.trim(),
      role: 'student',
    });
  };

  const fillQuickAccount = (quickEmail: string, quickPass: string) => {
    setEmail(quickEmail);
    setPassword(quickPass);
    setErrorMsg('');
  };

  return (
    <div className="min-h-[75vh] flex items-center justify-center p-4">
      <div className="w-full max-w-md space-y-6">
        {/* University Header Branding */}
        <div className="text-center space-y-3">
          {/* THẺ LOGO: Dễ dàng chỉnh sửa kích thước hoặc đổi hình ảnh trong file src/components/AppLogo.tsx */}
          <AppLogo size="lg" className="mx-auto" />
          
          <div>
            <div className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sky-100 text-sky-800 text-xs font-bold uppercase tracking-wider border border-sky-200 mb-2">
              <Building2 className="w-3.5 h-3.5" />
              <span>Trường Đại Học Hải Phòng</span>
            </div>
            <h2 className="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
              Hệ thống gợi ý đề tài tốt Nghiệp bằng AI
            </h2>
            <p className="text-xs text-slate-600 mt-1">
              Khoa Công Nghệ Thông Tin — Đăng nhập đúng phân hệ để truy cập chức năng
            </p>
          </div>
        </div>

        {/* Login Card */}
        <div className="bg-white border border-sky-100 rounded-3xl p-6 sm:p-8 shadow-xl shadow-sky-100/50 space-y-6">
          {errorMsg && (
            <div className="p-3.5 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-xs flex items-center gap-2.5">
              <AlertCircle className="w-4 h-4 shrink-0 text-red-500" />
              <span>{errorMsg}</span>
            </div>
          )}

          {!isRegisterMode ? (
            /* LOGIN FORM */
            <form onSubmit={handleStandardLogin} className="space-y-4">
              <div>
                <label className="block text-xs font-bold text-slate-700 mb-1.5">
                  Tài khoản Email:
                </label>
                <div className="relative">
                  <Mail className="w-4 h-4 absolute left-3.5 top-3 text-slate-400" />
                  <input
                    type="text"
                    value={email}
                    onChange={(e) => setEmail(e.target.value)}
                    placeholder="sinhvien@dhhp.edu.vn"
                    className="w-full pl-10 pr-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-sky-500 focus:ring-1 focus:ring-sky-500 transition"
                    required
                  />
                </div>
              </div>

              <div>
                <div className="flex justify-between items-center mb-1.5">
                  <label className="block text-xs font-bold text-slate-700">
                    Mật khẩu:
                  </label>
                  <span className="text-[11px] text-sky-600 hover:underline cursor-pointer">
                    Quên mật khẩu?
                  </span>
                </div>
                <div className="relative">
                  <Lock className="w-4 h-4 absolute left-3.5 top-3 text-slate-400" />
                  <input
                    type="password"
                    value={password}
                    onChange={(e) => setPassword(e.target.value)}
                    placeholder="••••••••"
                    className="w-full pl-10 pr-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-sky-500 focus:ring-1 focus:ring-sky-500 transition"
                    required
                  />
                </div>
              </div>

              <button
                type="submit"
                className="w-full py-3 px-4 bg-sky-600 hover:bg-sky-700 text-white rounded-xl font-bold text-xs transition shadow-md shadow-sky-600/20 flex items-center justify-center gap-2 mt-2"
              >
                <span>Đăng Nhập Vào Hệ Thống</span>
                <ArrowRight className="w-4 h-4" />
              </button>

              {/* Quick Preset Credentials Reference */}
              <div className="p-3.5 bg-sky-50/60 border border-sky-100 rounded-2xl space-y-2 text-xs">
                <div className="flex items-center gap-1.5 font-bold text-slate-700">
                  <KeyRound className="w-3.5 h-3.5 text-sky-600 shrink-0" />
                  <span>Chọn nhanh tài khoản mẫu:</span>
                </div>
                
                <div className="space-y-1.5 text-[11px]">
                  <div 
                    onClick={() => fillQuickAccount('sinhvien@dhhp.edu.vn', 'admin')}
                    className="flex items-center justify-between p-2 rounded-xl bg-white hover:bg-sky-100/50 border border-sky-200 cursor-pointer transition shadow-2xs"
                  >
                    <span className="text-sky-700 font-bold flex items-center gap-1">
                      <GraduationCap className="w-3 h-3" /> Sinh Viên:
                    </span>
                    <span className="text-slate-600 font-mono">sinhvien@dhhp.edu.vn / <strong>admin</strong></span>
                  </div>

                  <div 
                    onClick={() => fillQuickAccount('giangvien@dhhp.edu.vn', 'admin')}
                    className="flex items-center justify-between p-2 rounded-xl bg-white hover:bg-amber-100/50 border border-amber-200 cursor-pointer transition shadow-2xs"
                  >
                    <span className="text-amber-700 font-bold flex items-center gap-1">
                      <Users className="w-3 h-3" /> Giảng Viên:
                    </span>
                    <span className="text-slate-600 font-mono">giangvien@dhhp.edu.vn / <strong>admin</strong></span>
                  </div>

                  <div 
                    onClick={() => fillQuickAccount('admin@dhhp.edu.vn', 'admin')}
                    className="flex items-center justify-between p-2 rounded-xl bg-white hover:bg-red-100/50 border border-red-200 cursor-pointer transition shadow-2xs"
                  >
                    <span className="text-red-700 font-bold flex items-center gap-1">
                      <Shield className="w-3 h-3" /> Quản Trị (Admin):
                    </span>
                    <span className="text-slate-600 font-mono">admin@dhhp.edu.vn / <strong>admin</strong></span>
                  </div>
                </div>
              </div>

              <div className="text-center pt-1">
                <button
                  type="button"
                  onClick={() => setIsRegisterMode(true)}
                  className="text-xs text-sky-600 hover:underline font-semibold"
                >
                  Chưa có tài khoản sinh viên? Đăng ký tại đây
                </button>
              </div>
            </form>
          ) : (
            /* REGISTER FORM */
            <form onSubmit={handleRegisterSubmit} className="space-y-3.5 text-xs">
              <div className="border-b border-slate-100 pb-2">
                <h3 className="text-sm font-bold text-slate-900 uppercase tracking-wide">
                  Đăng Ký Tài Khoản Sinh Viên
                </h3>
              </div>

              <div>
                <label className="block font-bold text-slate-700 mb-1">Họ và Tên (*):</label>
                <input
                  type="text"
                  value={regName}
                  onChange={e => setRegName(e.target.value)}
                  placeholder="Ví dụ: Nguyễn Văn An"
                  className="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 font-semibold focus:outline-none focus:bg-white focus:border-sky-500"
                  required
                />
              </div>

              <div className="grid grid-cols-2 gap-3">
                <div>
                  <label className="block font-bold text-slate-700 mb-1">Mã Sinh Viên:</label>
                  <input
                    type="text"
                    value={regCode}
                    onChange={e => setRegCode(e.target.value)}
                    placeholder="SV2025001"
                    className="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 font-mono focus:outline-none focus:bg-white focus:border-sky-500"
                  />
                </div>
                <div>
                  <label className="block font-bold text-slate-700 mb-1">Chuyên Ngành:</label>
                  <input
                    type="text"
                    value={regMajor}
                    onChange={e => setRegMajor(e.target.value)}
                    className="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 focus:outline-none focus:bg-white focus:border-sky-500"
                  />
                </div>
              </div>

              <div>
                <label className="block font-bold text-slate-700 mb-1">Email (*):</label>
                <input
                  type="email"
                  value={regEmail}
                  onChange={e => setRegEmail(e.target.value)}
                  placeholder="an.nguyen@dhhp.edu.vn"
                  className="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 focus:outline-none focus:bg-white focus:border-sky-500"
                  required
                />
              </div>

              <div>
                <label className="block font-bold text-slate-700 mb-1">Mật khẩu (*):</label>
                <input
                  type="password"
                  value={regPassword}
                  onChange={e => setRegPassword(e.target.value)}
                  placeholder="••••••••"
                  className="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 focus:outline-none focus:bg-white focus:border-sky-500"
                  required
                />
              </div>

              <button
                type="submit"
                className="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold transition shadow-md shadow-emerald-600/20 mt-2"
              >
                Hoàn Tất Đăng Ký & Đăng Nhập
              </button>

              <div className="text-center pt-1">
                <button
                  type="button"
                  onClick={() => setIsRegisterMode(false)}
                  className="text-slate-500 hover:text-sky-600 text-xs font-semibold"
                >
                  ← Đã có tài khoản? Quay lại đăng nhập
                </button>
              </div>
            </form>
          )}
        </div>
      </div>
    </div>
  );
};
