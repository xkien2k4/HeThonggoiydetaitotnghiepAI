import React from 'react';
import { 
  GraduationCap, 
  Users, 
  Shield, 
  Code2, 
  LogOut, 
  Sparkles,
  Building2
} from 'lucide-react';
import { AppLogo } from './AppLogo';

interface HeaderProps {
  currentUser: { email: string; name: string; role: 'student' | 'lecturer' | 'admin' } | null;
  onOpenCodeViewer: () => void;
  onLogout: () => void;
}

export const Header: React.FC<HeaderProps> = ({
  currentUser,
  onOpenCodeViewer,
  onLogout,
}) => {
  return (
    <header className="sticky top-0 z-40 w-full backdrop-blur-md bg-white/95 border-b border-sky-100 shadow-sm transition-all">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="flex items-center justify-between h-16 sm:h-20">
          {/* Brand Logo & University Name */}
          <div className="flex items-center gap-3">
            {/* THẺ LOGO: Dễ dàng chỉnh sửa kích thước hoặc đổi hình ảnh trong file src/components/AppLogo.tsx */}
            <AppLogo size="md" />

            <div>
              <div className="flex items-center gap-2">
                <span className="text-xs font-bold px-2 py-0.5 rounded-full bg-sky-50 text-sky-700 border border-sky-200 uppercase tracking-wider flex items-center gap-1">
                  <Building2 className="w-3.5 h-3.5" /> Trường Đại học Hải Phòng
                </span>
                <span className="text-xs font-bold px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200 flex items-center gap-1">
                  <Sparkles className="w-3.5 h-3.5 text-amber-500" /> Gemini AI
                </span>
              </div>
              <h1 className="text-sm sm:text-base font-black tracking-tight text-slate-900 mt-0.5">
                Hệ Thống Gợi Ý Đề Tài Tốt Nghiệp AI
              </h1>
            </div>
          </div>

          {/* Right Action Controls */}
          <div className="flex items-center gap-2 sm:gap-3">
            {/* Laravel 11 Code Viewer Button */}
            <button
              onClick={onOpenCodeViewer}
              className="hidden lg:flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-red-50 hover:bg-red-100 border border-red-200 text-red-700 text-xs font-bold transition shadow-xs"
              title="Xem Kiến trúc & Mã nguồn Laravel 11 Backend"
            >
              <Code2 className="w-3.5 h-3.5 text-red-600" />
              <span>Mã Nguồn Laravel 11</span>
            </button>

            {/* Current User Role Info & Logout */}
            {currentUser && (
              <div className="flex items-center gap-2 pl-2 border-l border-slate-200">
                <div className="hidden sm:flex flex-col text-right">
                  <span className="text-xs font-bold text-slate-900 truncate max-w-[150px]">
                    {currentUser.name}
                  </span>
                  <span className="text-[10px] font-bold uppercase tracking-wider">
                    {currentUser.role === 'admin' && (
                      <span className="text-red-700 bg-red-50 px-1.5 py-0.5 rounded border border-red-200 inline-flex items-center gap-0.5">
                        <Shield className="w-2.5 h-2.5" /> Quản Trị Viên
                      </span>
                    )}
                    {currentUser.role === 'lecturer' && (
                      <span className="text-amber-700 bg-amber-50 px-1.5 py-0.5 rounded border border-amber-200 inline-flex items-center gap-0.5">
                        <Users className="w-2.5 h-2.5" /> Giảng Viên
                      </span>
                    )}
                    {currentUser.role === 'student' && (
                      <span className="text-sky-700 bg-sky-50 px-1.5 py-0.5 rounded border border-sky-200 inline-flex items-center gap-0.5">
                        <GraduationCap className="w-2.5 h-2.5" /> Sinh Viên
                      </span>
                    )}
                  </span>
                </div>

                <button
                  onClick={onLogout}
                  className="p-2 sm:px-2.5 sm:py-1.5 rounded-xl bg-red-50 hover:bg-red-100 border border-red-200 text-red-600 text-xs font-bold transition flex items-center gap-1.5"
                  title="Đăng xuất"
                >
                  <LogOut className="w-3.5 h-3.5" />
                  <span className="hidden md:inline">Thoát</span>
                </button>
              </div>
            )}
          </div>
        </div>
      </div>
    </header>
  );
};
