import React from 'react';
import { X, Scale } from 'lucide-react';
import { RecommendedTopic } from '../types';

interface CompareModalProps {
  topics: RecommendedTopic[];
  onClose: () => void;
  onRemoveFromCompare: (topicId: string) => void;
}

export const CompareModal: React.FC<CompareModalProps> = ({
  topics,
  onClose,
  onRemoveFromCompare,
}) => {
  if (!topics.length) return null;

  return (
    <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs overflow-y-auto">
      <div className="relative w-full max-w-6xl bg-white border border-sky-100 rounded-3xl shadow-2xl overflow-hidden text-slate-800 my-auto">
        {/* Header */}
        <div className="p-6 bg-sky-50/50 border-b border-sky-100 flex items-center justify-between">
          <div className="flex items-center gap-2">
            <Scale className="w-5 h-5 text-sky-600" />
            <h2 className="text-base sm:text-lg font-black text-slate-900">
              So Sánh Đề Tài Tốt Nghiệp ({topics.length})
            </h2>
          </div>
          <button
            onClick={onClose}
            className="p-2 rounded-xl text-slate-400 hover:text-slate-900 hover:bg-slate-100 transition"
          >
            <X className="w-5 h-5" />
          </button>
        </div>

        {/* Comparison Table Grid */}
        <div className="p-6 overflow-x-auto">
          <div
            className="grid gap-4 min-w-[650px]"
            style={{ gridTemplateColumns: `repeat(${topics.length}, minmax(280px, 1fr))` }}
          >
            {topics.map(t => (
              <div
                key={t.id}
                className="bg-slate-50/60 border border-slate-200 rounded-2xl p-5 flex flex-col justify-between relative space-y-4 shadow-2xs"
              >
                <button
                  onClick={() => onRemoveFromCompare(t.id)}
                  className="absolute top-3 right-3 text-slate-400 hover:text-red-500 transition"
                  title="Bỏ khỏi so sánh"
                >
                  <X className="w-4 h-4" />
                </button>

                <div>
                  <div className="flex items-center gap-2 mb-2">
                    <span className="px-2 py-0.5 rounded-lg text-[10px] font-bold bg-sky-100 text-sky-800 border border-sky-200">
                      {t.category}
                    </span>
                    <span className="px-2 py-0.5 rounded-lg text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                      {t.suitabilityScore}% Phù hợp
                    </span>
                  </div>

                  <h3 className="font-bold text-sm text-slate-900 mb-1 line-clamp-2">{t.title}</h3>
                  <p className="text-[11px] text-slate-500 italic mb-3 line-clamp-1">{t.englishTitle}</p>

                  <div className="p-3 rounded-xl bg-white border border-slate-200 text-xs text-slate-700 mb-3 shadow-2xs">
                    <span className="font-bold text-sky-800 block mb-0.5">Lý do gợi ý:</span>
                    <p className="line-clamp-3">{t.reasoning}</p>
                  </div>

                  <div className="space-y-3 text-xs">
                    <div>
                      <span className="text-slate-500 font-bold block mb-1">Mức độ khó:</span>
                      <span className="font-semibold text-slate-800">{t.difficulty}</span>
                    </div>

                    <div>
                      <span className="text-slate-500 font-bold block mb-1">Thời gian dự kiến:</span>
                      <span className="font-semibold text-slate-800">{t.estimatedMonths} tháng</span>
                    </div>

                    <div>
                      <span className="text-slate-500 font-bold block mb-1">Tech Stack chính:</span>
                      <div className="flex flex-wrap gap-1">
                        {[
                          ...(t.recommendedTechStack.frontend || []),
                          ...(t.recommendedTechStack.backend || []),
                          ...(t.recommendedTechStack.aiModel || []),
                        ].map((item, idx) => (
                          <span
                            key={idx}
                            className="px-1.5 py-0.5 rounded-lg text-[10px] bg-white text-slate-700 border border-slate-200 font-medium"
                          >
                            {item}
                          </span>
                        ))}
                      </div>
                    </div>

                    <div>
                      <span className="text-slate-500 font-bold block mb-1">Giá trị sự nghiệp CV:</span>
                      <p className="text-slate-700 text-[11px] line-clamp-3">{t.careerImpact}</p>
                    </div>
                  </div>
                </div>
              </div>
            ))}
          </div>
        </div>
      </div>
    </div>
  );
};
