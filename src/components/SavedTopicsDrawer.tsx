import React, { useState } from 'react';
import { Bookmark, X, Trash2, Copy, Check, ExternalLink, GraduationCap } from 'lucide-react';
import { RecommendedTopic } from '../types';

interface SavedTopicsDrawerProps {
  isOpen: boolean;
  onClose: () => void;
  savedTopics: RecommendedTopic[];
  onRemoveSaved: (topicId: string) => void;
  onViewDetail: (topic: RecommendedTopic) => void;
}

export const SavedTopicsDrawer: React.FC<SavedTopicsDrawerProps> = ({
  isOpen,
  onClose,
  savedTopics,
  onRemoveSaved,
  onViewDetail,
}) => {
  if (!isOpen) return null;

  const [copied, setCopied] = useState(false);

  const handleCopySummary = () => {
    if (!savedTopics.length) return;
    const text = savedTopics
      .map(
        (t, idx) =>
          `[${idx + 1}] ${t.title}\n` +
          `   - Tên tiếng Anh: ${t.englishTitle}\n` +
          `   - Lĩnh vực: ${t.category} | Mức độ phù hợp: ${t.suitabilityScore}%\n` +
          `   - Công nghệ: ${[
            ...(t.recommendedTechStack.frontend || []),
            ...(t.recommendedTechStack.backend || []),
            ...(t.recommendedTechStack.aiModel || []),
          ].join(', ')}\n`
      )
      .join('\n');

    navigator.clipboard.writeText(`DANH SÁCH ĐỀ TÀI ĐĂNG KÝ TỐT NGHIỆP:\n\n${text}`);
    setCopied(true);
    setTimeout(() => setCopied(false), 2000);
  };

  return (
    <div className="fixed inset-0 z-50 flex justify-end bg-slate-900/60 backdrop-blur-xs">
      <div className="w-full max-w-md bg-white border-l border-sky-100 h-full flex flex-col text-slate-800 shadow-2xl">
        {/* Header */}
        <div className="p-5 bg-sky-50/60 border-b border-sky-100 flex items-center justify-between">
          <div className="flex items-center gap-2">
            <Bookmark className="w-5 h-5 text-sky-600" />
            <h2 className="font-bold text-base text-slate-900">Đề Tài Đã Chọn ({savedTopics.length})</h2>
          </div>
          <button
            onClick={onClose}
            className="p-1.5 rounded-xl text-slate-400 hover:text-slate-900 hover:bg-slate-100 transition"
          >
            <X className="w-5 h-5" />
          </button>
        </div>

        {/* Content */}
        <div className="flex-1 overflow-y-auto p-5 space-y-4">
          {savedTopics.length === 0 ? (
            <div className="text-center py-12 text-slate-400 text-xs">
              <GraduationCap className="w-10 h-10 mx-auto mb-3 opacity-40 text-slate-400" />
              <p>Chưa có đề tài nào được chọn.</p>
              <p className="mt-1">Nhấn biểu tượng Thẻ Lưu ở từng đề tài để thêm vào đây.</p>
            </div>
          ) : (
            savedTopics.map(t => (
              <div
                key={t.id}
                className="p-4 bg-slate-50/70 border border-slate-200 rounded-2xl space-y-2 hover:border-sky-300 transition shadow-2xs"
              >
                <div className="flex items-start justify-between gap-2">
                  <span className="px-2 py-0.5 rounded-lg text-[10px] font-bold bg-sky-100 text-sky-800 border border-sky-200">
                    {t.category}
                  </span>
                  <button
                    onClick={() => onRemoveSaved(t.id)}
                    className="text-slate-400 hover:text-red-500 transition"
                  >
                    <Trash2 className="w-4 h-4" />
                  </button>
                </div>

                <h4
                  onClick={() => {
                    onViewDetail(t);
                    onClose();
                  }}
                  className="font-bold text-xs text-slate-900 hover:text-sky-700 cursor-pointer transition line-clamp-2"
                >
                  {t.title}
                </h4>

                <p className="text-[11px] text-slate-600 line-clamp-2">{t.problemStatement}</p>

                <div className="pt-2 flex items-center justify-between text-[11px] border-t border-slate-200">
                  <span className="text-emerald-700 font-bold">{t.suitabilityScore}% Phù hợp</span>
                  <button
                    onClick={() => {
                      onViewDetail(t);
                      onClose();
                    }}
                    className="text-sky-600 hover:underline flex items-center gap-1 font-bold"
                  >
                    Xem đề cương <ExternalLink className="w-3 h-3" />
                  </button>
                </div>
              </div>
            ))
          )}
        </div>

        {/* Footer actions */}
        {savedTopics.length > 0 && (
          <div className="p-4 bg-slate-50 border-t border-slate-200 space-y-2">
            <button
              onClick={handleCopySummary}
              className="w-full py-2.5 px-4 bg-sky-600 hover:bg-sky-700 text-white rounded-xl text-xs font-bold transition flex items-center justify-center gap-2 shadow-xs cursor-pointer"
            >
              {copied ? <Check className="w-4 h-4 text-emerald-300" /> : <Copy className="w-4 h-4" />}
              <span>{copied ? 'Đã sao chép danh sách' : 'Sao chép danh sách đăng ký'}</span>
            </button>
          </div>
        )}
      </div>
    </div>
  );
};
