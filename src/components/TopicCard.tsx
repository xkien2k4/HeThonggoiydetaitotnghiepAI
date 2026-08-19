import React from 'react';
import {
  Sparkles,
  Clock,
  Layers,
  ChevronRight,
  Bookmark,
  Scale,
  Brain,
  AlertTriangle,
  UserCheck
} from 'lucide-react';
import { RecommendedTopic } from '../types';

interface TopicCardProps {
  topic: RecommendedTopic;
  rank?: number;
  isSaved: boolean;
  isCompared: boolean;
  onViewDetail: (topic: RecommendedTopic) => void;
  onToggleSave: (topic: RecommendedTopic) => void;
  onToggleCompare: (topic: RecommendedTopic) => void;
  onRegisterTopic?: (topic: RecommendedTopic) => void;
}

export const TopicCard: React.FC<TopicCardProps> = ({
  topic,
  rank,
  isSaved,
  isCompared,
  onViewDetail,
  onToggleSave,
  onToggleCompare,
  onRegisterTopic,
}) => {
  const getDifficultyColor = (diff: string) => {
    switch (diff) {
      case 'Vừa sức':
        return 'bg-emerald-50 text-emerald-700 border-emerald-200';
      case 'Khá':
        return 'bg-sky-50 text-sky-700 border-sky-200';
      case 'Thách thức':
        return 'bg-amber-50 text-amber-700 border-amber-200';
      default:
        return 'bg-slate-100 text-slate-700 border-slate-200';
    }
  };

  const techStackList = [
    ...(topic.recommendedTechStack.frontend || []),
    ...(topic.recommendedTechStack.backend || []),
    ...(topic.recommendedTechStack.aiModel || []),
    ...(topic.recommendedTechStack.database || []),
  ].slice(0, 5);

  return (
    <div className="bg-white border border-sky-100 hover:border-sky-300 rounded-3xl p-5 shadow-lg shadow-sky-100/30 hover:shadow-xl hover:shadow-sky-100/60 transition-all duration-200 flex flex-col justify-between group relative overflow-hidden text-slate-800">
      {/* Top Header */}
      <div>
        <div className="flex items-start justify-between gap-3 mb-3">
          <div className="flex flex-wrap items-center gap-2">
            {rank && (
              <span className="px-2 py-0.5 rounded-lg text-xs font-black bg-amber-400 text-slate-950 shadow-2xs">
                Top {rank}
              </span>
            )}
            <span className="px-2.5 py-0.5 rounded-lg text-[11px] font-bold bg-sky-50 text-sky-700 border border-sky-200 uppercase tracking-wider">
              {topic.category}
            </span>
            <span
              className={`px-2.5 py-0.5 rounded-lg text-[11px] font-bold border ${getDifficultyColor(
                topic.difficulty
              )}`}
            >
              {topic.difficulty}
            </span>
          </div>

          <div className="flex items-center gap-1.5 shrink-0">
            <div
              className="flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-black"
              title="Độ phù hợp dựa trên Kỹ năng & Điểm số của bạn"
            >
              <Sparkles className="w-3.5 h-3.5 text-amber-500" />
              <span>{topic.suitabilityScore}% Khớp</span>
            </div>
          </div>
        </div>

        {/* Title */}
        <h3
          onClick={() => onViewDetail(topic)}
          className="text-base font-bold text-slate-900 group-hover:text-sky-700 cursor-pointer transition line-clamp-2 mb-1"
        >
          {topic.title}
        </h3>
        <p className="text-xs text-slate-500 italic mb-3 line-clamp-1">{topic.englishTitle}</p>

        {/* Reasoning highlight */}
        <div className="p-3 rounded-2xl bg-sky-50/60 border border-sky-100 mb-3 text-xs text-slate-700 leading-relaxed">
          <div className="font-bold text-sky-800 mb-1 flex items-center gap-1">
            <Brain className="w-3.5 h-3.5 text-sky-600" /> Lí do AI đề xuất:
          </div>
          <p className="line-clamp-2">{topic.reasoning}</p>
        </div>

        {/* Hard Topic Warning (< 70% Completion Probability) */}
        {topic.completionProbability !== undefined && topic.completionProbability < 70 && (
          <div className="mb-3 p-2.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs flex items-center gap-2">
            <AlertTriangle className="w-4 h-4 shrink-0 text-amber-600 animate-pulse" />
            <div>
              <span className="font-bold text-amber-900">Cảnh báo đề tài khó:</span> Khả năng hoàn thành <strong>{topic.completionProbability}%</strong> (&lt; 70%). Cần cân nhắc kỹ!
            </div>
          </div>
        )}

        {/* Problem Statement snippet */}
        <p className="text-xs text-slate-600 line-clamp-2 mb-4 leading-relaxed">
          {topic.problemStatement}
        </p>

        {/* Tech stack & timeframe */}
        <div className="space-y-2 mb-4">
          <div className="flex items-center gap-2 text-xs text-slate-500">
            <Layers className="w-3.5 h-3.5 text-sky-600 shrink-0" />
            <span className="font-bold text-slate-700">Công nghệ chính:</span>
          </div>
          <div className="flex flex-wrap gap-1.5">
            {techStackList.map((tech, idx) => (
              <span
                key={idx}
                className="px-2 py-0.5 rounded-lg text-[11px] font-semibold bg-slate-100 text-slate-700 border border-slate-200"
              >
                {tech}
              </span>
            ))}
          </div>
        </div>
      </div>

      {/* Footer & Actions */}
      <div className="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2">
        <div className="flex items-center gap-1.5 text-xs text-slate-500 font-medium">
          <Clock className="w-3.5 h-3.5 text-slate-400" />
          <span>{topic.estimatedMonths} tháng</span>
        </div>

        <div className="flex items-center gap-1.5">
          {onRegisterTopic && (
            <button
              type="button"
              onClick={() => onRegisterTopic(topic)}
              className="px-2.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition flex items-center gap-1 shadow-xs"
              title="Đăng ký đề tài này ngay"
            >
              <UserCheck className="w-3.5 h-3.5" />
              <span>Đăng ký</span>
            </button>
          )}

          <button
            type="button"
            onClick={() => onToggleCompare(topic)}
            className={`p-1.5 rounded-xl border text-xs transition flex items-center gap-1 ${
              isCompared
                ? 'bg-purple-100 text-purple-800 border-purple-300'
                : 'bg-slate-50 text-slate-600 border-slate-200 hover:bg-slate-100'
            }`}
            title="Thêm vào danh sách so sánh đề tài"
          >
            <Scale className="w-3.5 h-3.5" />
          </button>

          <button
            type="button"
            onClick={() => onToggleSave(topic)}
            className={`p-1.5 rounded-xl border text-xs transition ${
              isSaved
                ? 'bg-amber-100 text-amber-800 border-amber-300'
                : 'bg-slate-50 text-slate-600 border-slate-200 hover:bg-slate-100'
            }`}
            title={isSaved ? 'Đã lưu vào danh sách đề tài' : 'Lưu đề tài'}
          >
            <Bookmark className="w-3.5 h-3.5" />
          </button>

          <button
            type="button"
            onClick={() => onViewDetail(topic)}
            className="flex items-center gap-1 px-3 py-1.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold transition shadow-xs"
          >
            <span>Đề cương</span>
            <ChevronRight className="w-3.5 h-3.5" />
          </button>
        </div>
      </div>
    </div>
  );
};
