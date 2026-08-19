import React from 'react';
import { GraduationCap } from 'lucide-react';

interface AppLogoProps {
  /** Kích thước logo: 'sm' (nhỏ), 'md' (vừa), 'lg' (lớn) */
  size?: 'sm' | 'md' | 'lg';
  /** Đường dẫn ảnh tùy chỉnh nếu muốn dùng logo trường (ví dụ: '/logo.png') */
  imageSrc?: string;
  className?: string;
}

/**
 * Component AppLogo: Hiển thị Logo Đại học / Hệ thống đề tài AI
 */
export const AppLogo: React.FC<AppLogoProps> = ({ 
  size = 'md', 
  imageSrc, 
  className = '' 
}) => {
  const sizeClasses = {
    sm: 'w-8 h-8 rounded-xl p-0.5',
    md: 'w-10 h-10 sm:w-12 sm:h-12 rounded-2xl p-0.5',
    lg: 'w-16 h-16 rounded-3xl p-0.5',
  };

  const innerRadiusClasses = {
    sm: 'rounded-[10px]',
    md: 'rounded-[14px]',
    lg: 'rounded-[22px]',
  };

  return (
    <div
      className={`inline-flex items-center justify-center bg-gradient-to-tr from-sky-500 via-blue-600 to-indigo-600 shadow-md shadow-sky-500/20 shrink-0 ${sizeClasses[size]} ${className}`}
    >
      <div
        className={`w-full h-full bg-white flex items-center justify-center overflow-hidden ${innerRadiusClasses[size]}`}
      >
        <img
          src={imageSrc || "/images/dhhp-logo.png"}
          alt="Logo Trường Đại học Hải Phòng"
          className="w-full h-full object-contain p-1"
        />
      </div>
    </div>
  );
};