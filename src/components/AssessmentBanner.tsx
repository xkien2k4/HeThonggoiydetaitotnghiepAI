import React from 'react';
import { Award, CheckCircle2, AlertCircle, Lightbulb } from 'lucide-react';
import { AIAnalysisResult } from '../types';

interface AssessmentBannerProps {
  assessment: AIAnalysisResult['overallAssessment'];
  studentName: string;
}

export const AssessmentBanner: React.FC<AssessmentBannerProps> = ({ assessment, studentName }) => {
  const getReadinessBadge = (rating: string) => {
    switch (rating) {
      case 'Rất cao':
        return 'bg-emerald-50 text-emerald-700 border-emerald-200';
      case 'Khá':
        return 'bg-sky-50 text-sky-700 border-sky-200';
      default:
        return 'bg-amber-50 text-amber-700 border-amber-200';
    }
  };

  return (
    <div className="bg-white border border-sky-100 rounded-3xl p-6 shadow-xl shadow-sky-100/30 text-slate-800 mb-8 relative overflow-hidden">
      <div className="absolute top-0 right-0 w-64 h-64 bg-sky-100/40 rounded-full blur-3xl -z-0 pointer-events-none" />

      <div className="relative z-10 space-y-4">
        <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4">
          <div className="flex items-center gap-3">
            <div className="w-10 h-10 rounded-2xl bg-sky-100 border border-sky-200 flex items-center justify-center text-sky-600">
              <Award className="w-5 h-5" />
            </div>
            <div>
              <h2 className="text-base sm:text-lg font-black text-slate-900">
                Đánh Giá Tổng Quan Sẵn Sàng Đồ Án — {studentName}
              </h2>
              <p className="text-xs text-slate-500">
                AI Gemini đã đối sánh hồ sơ kỹ năng & môn học của bạn với chuẩn đầu ra Đại học Hải Phòng
              </p>
            </div>
          </div>

          <div className="flex items-center gap-2">
            <span className="text-xs font-bold text-slate-600">Mức độ sẵn sàng:</span>
            <span
              className={`px-3 py-1 rounded-full text-xs font-bold border ${getReadinessBadge(
                assessment.readinessRating
              )}`}
            >
              {assessment.readinessRating}
            </span>
          </div>
        </div>

        <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
          {/* Strengths */}
          <div className="p-4 rounded-2xl bg-emerald-50/40 border border-emerald-100">
            <div className="flex items-center gap-2 text-emerald-800 font-bold text-xs uppercase tracking-wider mb-2">
              <CheckCircle2 className="w-4 h-4 text-emerald-600" />
              <span>Điểm mạnh nổi bật</span>
            </div>
            <ul className="space-y-1.5 text-xs text-slate-700">
              {assessment.strengths.map((item, idx) => (
                <li key={idx} className="flex items-start gap-2">
                  <span className="text-emerald-600 font-bold">•</span>
                  <span>{item}</span>
                </li>
              ))}
            </ul>
          </div>

          {/* Areas to improve */}
          <div className="p-4 rounded-2xl bg-amber-50/40 border border-amber-100">
            <div className="flex items-center gap-2 text-amber-800 font-bold text-xs uppercase tracking-wider mb-2">
              <AlertCircle className="w-4 h-4 text-amber-600" />
              <span>Cần chuẩn bị & bổ sung</span>
            </div>
            <ul className="space-y-1.5 text-xs text-slate-700">
              {assessment.areasToImprove.map((item, idx) => (
                <li key={idx} className="flex items-start gap-2">
                  <span className="text-amber-600 font-bold">•</span>
                  <span>{item}</span>
                </li>
              ))}
            </ul>
          </div>
        </div>

        {/* Advice */}
        <div className="p-4 rounded-2xl bg-sky-50 border border-sky-100 flex items-start gap-3">
          <Lightbulb className="w-5 h-5 text-sky-600 shrink-0 mt-0.5" />
          <div>
            <div className="text-xs font-bold text-sky-900 uppercase tracking-wider mb-1">
              Lời khuyên chiến lược từ AI
            </div>
            <p className="text-xs text-slate-700 leading-relaxed">{assessment.summaryAdvice}</p>
          </div>
        </div>
      </div>
    </div>
  );
};
