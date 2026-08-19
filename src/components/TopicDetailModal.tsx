import React, { useState } from 'react';
import {
  X,
  Sparkles,
  Layers,
  BookOpen,
  HelpCircle,
  MessageSquare,
  Copy,
  Download,
  Send,
  Check,
  Brain,
  AlertTriangle,
  UserCheck,
  Database
} from 'lucide-react';
import { RecommendedTopic, StudentProfile, ChatMessage } from '../types';

interface TopicDetailModalProps {
  topic: RecommendedTopic | null;
  studentProfile: StudentProfile;
  onClose: () => void;
  isSaved: boolean;
  onToggleSave: (topic: RecommendedTopic) => void;
}

export const TopicDetailModal: React.FC<TopicDetailModalProps> = ({
  topic,
  studentProfile,
  onClose,
  isSaved,
  onToggleSave,
}) => {
  if (!topic) return null;

  const [activeTab, setActiveTab] = useState<'overview' | 'outline' | 'defense' | 'chat'>('overview');
  const [copied, setCopied] = useState(false);

  // Chat Advisor State
  const [chatMessages, setChatMessages] = useState<ChatMessage[]>([
    {
      id: 'welcome',
      sender: 'ai',
      text: `Chào bạn! Tôi là Cố vấn AI về đề tài "${topic.title}". Bạn có thắc mắc gì về cách triển khai, tìm tài liệu, công nghệ hay kinh nghiệm làm đề tài này không?`,
      timestamp: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }),
    },
  ]);
  const [chatInput, setChatInput] = useState('');
  const [isSending, setIsSending] = useState(false);

  const handleCopyOutline = () => {
    if (!topic.thesisOutline) return;
    const text = `
ĐỀ CƯƠNG ĐỀ TÀI TỐT NGHIỆP: ${topic.title}
Tên tiếng Anh: ${topic.englishTitle}
Lĩnh vực: ${topic.category} | Mức độ phù hợp: ${topic.suitabilityScore}%

1. BỐI CẢNH & BÀI TOÁN:
${topic.problemStatement}

2. ĐỀ CƯƠNG 5 CHƯƠNG CHI TIẾT:
- CHƯƠNG 1: MỞ ĐẦU
${topic.thesisOutline.chapter1}

- CHƯƠNG 2: CƠ SỞ LÝ THUYẾT
${topic.thesisOutline.chapter2}

- CHƯƠNG 3: PHÂN TÍCH VÀ THIẾT KẾ HỆ THỐNG
${topic.thesisOutline.chapter3}

- CHƯƠNG 4: THỰC NGHIỆM VÀ ĐÁNH GIÁ KẾT QUẢ
${topic.thesisOutline.chapter4}

- CHƯƠNG 5: KẾT LUẬN VÀ HƯỚNG PHÁT TRIỂN
${topic.thesisOutline.chapter5}

3. CÔNG NGHỆ SỬ DỤNG:
- Frontend: ${(topic.recommendedTechStack.frontend || []).join(', ')}
- Backend: ${(topic.recommendedTechStack.backend || []).join(', ')}
- AI/Model: ${(topic.recommendedTechStack.aiModel || []).join(', ')}
- Database: ${(topic.recommendedTechStack.database || []).join(', ')}
    `.trim();

    navigator.clipboard.writeText(text);
    setCopied(true);
    setTimeout(() => setCopied(false), 2000);
  };

  const handleDownloadMarkdown = () => {
    if (!topic.thesisOutline) return;
    const mdContent = `# Đề Cương Đề Tài Tốt Nghiệp: ${topic.title}\n\n` +
      `**Tên tiếng Anh:** ${topic.englishTitle}  \n` +
      `**Lĩnh vực:** ${topic.category}  \n` +
      `**Mức độ phù hợp:** ${topic.suitabilityScore}%  \n` +
      `**Thời gian dự kiến:** ${topic.estimatedMonths} tháng  \n\n` +
      `## 1. Tính Cấp Thiết & Bối Cảnh Bài Toán\n${topic.problemStatement}\n\n` +
      `## 2. Các Module / Chức Năng Chính\n${topic.mainFeatures.map(f => `- ${f}`).join('\n')}\n\n` +
      `## 3. Đề Cương 5 Chương\n` +
      `### Chương 1: Mở Đầu\n${topic.thesisOutline.chapter1}\n\n` +
      `### Chương 2: Cơ Sở Lý Thuyết\n${topic.thesisOutline.chapter2}\n\n` +
      `### Chương 3: Phân Tích & Thiết Kế\n${topic.thesisOutline.chapter3}\n\n` +
      `### Chương 4: Thực Nghiệm & Đánh Giá\n${topic.thesisOutline.chapter4}\n\n` +
      `### Chương 5: Kết Luận & Hướng Phát Triển\n${topic.thesisOutline.chapter5}\n\n` +
      `## 4. Công Nghệ Đề Xuất\n` +
      `- Frontend: ${(topic.recommendedTechStack.frontend || []).join(', ')}\n` +
      `- Backend: ${(topic.recommendedTechStack.backend || []).join(', ')}\n` +
      `- AI/Model: ${(topic.recommendedTechStack.aiModel || []).join(', ')}\n` +
      `- Database: ${(topic.recommendedTechStack.database || []).join(', ')}\n`;

    const blob = new Blob([mdContent], { type: 'text/markdown;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.setAttribute('download', `De_Cuong_${topic.id}.md`);
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
  };

  const handleSendMessage = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!chatInput.trim() || isSending) return;

    const userText = chatInput.trim();
    const userMsg: ChatMessage = {
      id: `usr-${Date.now()}`,
      sender: 'user',
      text: userText,
      timestamp: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }),
    };

    setChatMessages(prev => [...prev, userMsg]);
    setChatInput('');
    setIsSending(true);

    try {
      const response = await fetch('/api/chat-advisor', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          topic,
          studentProfile,
          userPrompt: userText,
          chatHistory: chatMessages,
        }),
      });

      const data = await response.json();
      const aiMsg: ChatMessage = {
        id: `ai-${Date.now()}`,
        sender: 'ai',
        text: data.reply || 'Cố vấn AI đang bận, vui lòng thử lại.',
        timestamp: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }),
      };
      setChatMessages(prev => [...prev, aiMsg]);
    } catch (err) {
      console.error(err);
      setChatMessages(prev => [
        ...prev,
        {
          id: `err-${Date.now()}`,
          sender: 'ai',
          text: 'Có lỗi mạng khi kết nối tới AI Advisor.',
          timestamp: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }),
        },
      ]);
    } finally {
      setIsSending(false);
    }
  };

  return (
    <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs overflow-y-auto">
      <div className="relative w-full max-w-4xl bg-white border border-sky-100 rounded-3xl shadow-2xl overflow-hidden text-slate-800 max-h-[90vh] flex flex-col my-auto">
        {/* Header */}
        <div className="p-6 bg-sky-50/50 border-b border-sky-100 flex items-start justify-between gap-4">
          <div>
            <div className="flex flex-wrap items-center gap-2 mb-2">
              <span className="px-2.5 py-0.5 rounded-lg text-xs font-bold bg-sky-100 text-sky-800 border border-sky-200">
                {topic.category}
              </span>
              <span className="px-2.5 py-0.5 rounded-lg text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                {topic.suitabilityScore}% Phù hợp
              </span>
              <span className="px-2.5 py-0.5 rounded-lg text-xs font-semibold bg-white text-slate-700 border border-slate-200">
                Độ khó: {topic.difficulty}
              </span>
            </div>
            <h2 className="text-xl font-black text-slate-900 leading-snug">{topic.title}</h2>
            <p className="text-xs text-slate-500 italic mt-0.5">{topic.englishTitle}</p>
          </div>

          <div className="flex items-center gap-2 shrink-0">
            <button
              onClick={() => onToggleSave(topic)}
              className={`p-2 px-3 rounded-xl border text-xs font-bold transition ${
                isSaved
                  ? 'bg-amber-500 text-white border-amber-500 shadow-xs'
                  : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'
              }`}
            >
              {isSaved ? 'Đã lưu' : 'Lưu đề tài'}
            </button>
            <button
              onClick={onClose}
              className="p-2 rounded-xl text-slate-400 hover:text-slate-900 hover:bg-slate-100 transition"
            >
              <X className="w-5 h-5" />
            </button>
          </div>
        </div>

        {/* Tabs Bar */}
        <div className="flex border-b border-sky-100 bg-white px-6 gap-2 sm:gap-6 overflow-x-auto text-xs font-bold">
          <button
            onClick={() => setActiveTab('overview')}
            className={`py-3 border-b-2 transition flex items-center gap-1.5 whitespace-nowrap ${
              activeTab === 'overview'
                ? 'border-sky-600 text-sky-700'
                : 'border-transparent text-slate-500 hover:text-slate-800'
            }`}
          >
            <Layers className="w-4 h-4" /> Tổng quan & Công nghệ
          </button>

          <button
            onClick={() => setActiveTab('outline')}
            className={`py-3 border-b-2 transition flex items-center gap-1.5 whitespace-nowrap ${
              activeTab === 'outline'
                ? 'border-sky-600 text-sky-700'
                : 'border-transparent text-slate-500 hover:text-slate-800'
            }`}
          >
            <BookOpen className="w-4 h-4" /> Đề cương 5 Chương
          </button>

          <button
            onClick={() => setActiveTab('defense')}
            className={`py-3 border-b-2 transition flex items-center gap-1.5 whitespace-nowrap ${
              activeTab === 'defense'
                ? 'border-sky-600 text-sky-700'
                : 'border-transparent text-slate-500 hover:text-slate-800'
            }`}
          >
            <HelpCircle className="w-4 h-4" /> Phản biện Hội đồng
          </button>

          <button
            onClick={() => setActiveTab('chat')}
            className={`py-3 border-b-2 transition flex items-center gap-1.5 whitespace-nowrap ${
              activeTab === 'chat'
                ? 'border-sky-600 text-sky-700'
                : 'border-transparent text-slate-500 hover:text-slate-800'
            }`}
          >
            <MessageSquare className="w-4 h-4 text-purple-600" /> Hỏi AI Advisor
          </button>
        </div>

        {/* Tab Contents */}
        <div className="p-6 overflow-y-auto flex-1 space-y-6">
          {activeTab === 'overview' && (
            <div className="space-y-6">
              {/* Match Score Breakdown & Completion Gauge */}
              <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div className="md:col-span-2 p-5 rounded-2xl bg-sky-50/40 border border-sky-100 space-y-3">
                  <h4 className="text-xs font-bold uppercase tracking-wider text-sky-900 flex items-center justify-between">
                    <span>Chi Tiết Điểm Khớp AI (Match Score Breakdown)</span>
                    <span className="text-emerald-700 font-black text-sm">{topic.suitabilityScore}% Tổng thể</span>
                  </h4>

                  <div className="grid grid-cols-2 sm:grid-cols-3 gap-2.5 text-[11px] pt-1">
                    <div className="p-2.5 rounded-xl bg-white border border-sky-100 shadow-2xs">
                      <div className="text-slate-500">Kỹ năng lập trình (60%):</div>
                      <div className="font-bold text-slate-900 text-xs mt-0.5">{topic.matchScoreBreakdown?.skillsMatchScore ?? Math.round(topic.suitabilityScore * 0.95)}%</div>
                    </div>
                    <div className="p-2.5 rounded-xl bg-white border border-sky-100 shadow-2xs">
                      <div className="text-slate-500">Điểm môn học (20%):</div>
                      <div className="font-bold text-slate-900 text-xs mt-0.5">{topic.matchScoreBreakdown?.academicMatchScore ?? Math.round(topic.suitabilityScore * 0.9)}%</div>
                    </div>
                    <div className="p-2.5 rounded-xl bg-white border border-sky-100 shadow-2xs">
                      <div className="text-slate-500">Sở thích NC (20%):</div>
                      <div className="font-bold text-slate-900 text-xs mt-0.5">{topic.matchScoreBreakdown?.interestMatchScore ?? Math.round(topic.suitabilityScore * 0.88)}%</div>
                    </div>
                    <div className="p-2.5 rounded-xl bg-white border border-sky-100 shadow-2xs">
                      <div className="text-slate-500">Mục tiêu nghề nghiệp:</div>
                      <div className="font-bold text-slate-900 text-xs mt-0.5">{topic.matchScoreBreakdown?.careerMatchScore ?? 90}%</div>
                    </div>
                    <div className="p-2.5 rounded-xl bg-white border border-sky-100 shadow-2xs">
                      <div className="text-slate-500">Công nghệ yêu thích:</div>
                      <div className="font-bold text-slate-900 text-xs mt-0.5">{topic.matchScoreBreakdown?.techStackMatchScore ?? 85}%</div>
                    </div>
                    <div className="p-2.5 rounded-xl bg-white border border-sky-100 shadow-2xs">
                      <div className="text-slate-500">Mức độ phù hợp độ khó:</div>
                      <div className="font-bold text-slate-900 text-xs mt-0.5">{topic.matchScoreBreakdown?.difficultyFitScore ?? 92}%</div>
                    </div>
                  </div>
                </div>

                <div className={`p-5 rounded-2xl border flex flex-col justify-between ${
                  (topic.completionProbability ?? 85) < 70
                    ? 'bg-amber-50 border-amber-200'
                    : 'bg-emerald-50 border-emerald-200'
                }`}>
                  <div>
                    <div className="text-[11px] font-bold uppercase tracking-wider text-slate-700">Xác Suất Hoàn Thành</div>
                    <div className={`text-3xl font-black mt-1 ${
                      (topic.completionProbability ?? 85) < 70 ? 'text-amber-700' : 'text-emerald-700'
                    }`}>
                      {topic.completionProbability ?? 85}%
                    </div>
                  </div>

                  <p className="text-[11px] text-slate-600 mt-2 leading-relaxed">
                    {(topic.completionProbability ?? 85) < 70 ? (
                      <span className="text-amber-800 font-semibold">
                        ⚠️ <strong>Cảnh báo độ khó:</strong> Đề tài này vượt nhẹ so với kỹ năng hiện tại. Cần đầu tư thêm thời gian tự học công nghệ mới.
                      </span>
                    ) : (
                      <span className="text-emerald-800 font-semibold">
                        ✓ <strong>Đánh giá an toàn:</strong> Bạn có đủ nền tảng kiến thức để thực hiện thành công đề tài này đúng hạn.
                      </span>
                    )}
                  </p>
                </div>
              </div>

              {/* Reason */}
              <div className="p-4 rounded-2xl bg-sky-50 border border-sky-100">
                <h4 className="text-xs font-bold uppercase tracking-wider text-sky-900 mb-2 flex items-center gap-1.5">
                  <Brain className="w-4 h-4 text-sky-600" /> Tại sao đề tài này rất phù hợp với bạn?
                </h4>
                <p className="text-xs text-slate-700 leading-relaxed">{topic.reasoning}</p>
              </div>

              {/* Problem statement */}
              <div>
                <h4 className="text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                  Bối cảnh & Bức thiết của đề tài
                </h4>
                <p className="text-xs text-slate-700 leading-relaxed bg-slate-50 p-4 rounded-2xl border border-slate-200">
                  {topic.problemStatement}
                </p>
              </div>

              {/* Features */}
              <div>
                <h4 className="text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                  Các Module & Chức năng cốt lõi
                </h4>
                <div className="grid grid-cols-1 sm:grid-cols-2 gap-2">
                  {topic.mainFeatures.map((feat, idx) => (
                    <div
                      key={idx}
                      className="p-3 bg-white border border-slate-200 rounded-xl text-xs text-slate-800 flex items-start gap-2 shadow-2xs"
                    >
                      <span className="w-5 h-5 rounded-lg bg-sky-100 text-sky-700 font-bold text-[11px] flex items-center justify-center shrink-0">
                        {idx + 1}
                      </span>
                      <span>{feat}</span>
                    </div>
                  ))}
                </div>
              </div>

              {/* Recommended Tech Stack Grid */}
              <div>
                <h4 className="text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                  Kiến trúc & Tech Stack Khuyên Dùng
                </h4>
                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                  {topic.recommendedTechStack.frontend?.length ? (
                    <div className="p-3.5 bg-slate-50 rounded-2xl border border-slate-200 text-xs">
                      <div className="font-bold text-slate-900 mb-1">Frontend</div>
                      <div className="text-slate-600">{topic.recommendedTechStack.frontend.join(', ')}</div>
                    </div>
                  ) : null}

                  {topic.recommendedTechStack.backend?.length ? (
                    <div className="p-3.5 bg-slate-50 rounded-2xl border border-slate-200 text-xs">
                      <div className="font-bold text-slate-900 mb-1">Backend</div>
                      <div className="text-slate-600">{topic.recommendedTechStack.backend.join(', ')}</div>
                    </div>
                  ) : null}

                  {topic.recommendedTechStack.aiModel?.length ? (
                    <div className="p-3.5 bg-slate-50 rounded-2xl border border-slate-200 text-xs">
                      <div className="font-bold text-slate-900 mb-1">Mô hình AI / Thuật toán</div>
                      <div className="text-slate-600">{topic.recommendedTechStack.aiModel.join(', ')}</div>
                    </div>
                  ) : null}

                  {topic.recommendedTechStack.database?.length ? (
                    <div className="p-3.5 bg-slate-50 rounded-2xl border border-slate-200 text-xs">
                      <div className="font-bold text-slate-900 mb-1">Cơ sở dữ liệu</div>
                      <div className="text-slate-600">{topic.recommendedTechStack.database.join(', ')}</div>
                    </div>
                  ) : null}
                </div>
              </div>

              {/* Datasets & Resources & Mentors */}
              <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div className="p-4 bg-slate-50 rounded-2xl border border-slate-200 text-xs space-y-2">
                  <div className="font-bold text-slate-900 flex items-center gap-1.5">
                    <Database className="w-4 h-4 text-sky-600" /> Dữ liệu & Tài nguyên cần chuẩn bị:
                  </div>
                  <ul className="list-disc list-inside text-slate-600 space-y-1">
                    {topic.datasetsOrResources.map((res, idx) => (
                      <li key={idx}>{res}</li>
                    ))}
                  </ul>
                </div>

                <div className="p-4 bg-slate-50 rounded-2xl border border-slate-200 text-xs space-y-2">
                  <div className="font-bold text-slate-900 flex items-center gap-1.5">
                    <UserCheck className="w-4 h-4 text-emerald-600" /> Giảng viên Hướng dẫn phù hợp:
                  </div>
                  <p className="text-slate-600 leading-relaxed">{topic.suggestedMentorProfile}</p>
                </div>
              </div>

              {/* Potential risks */}
              <div className="p-4 rounded-2xl bg-amber-50/60 border border-amber-200 text-xs">
                <div className="font-bold text-amber-900 mb-2 flex items-center gap-1.5">
                  <AlertTriangle className="w-4 h-4 text-amber-600" /> Rủi ro tiềm ẩn & Hướng khắc phục:
                </div>
                <ul className="list-disc list-inside text-slate-700 space-y-1">
                  {topic.potentialRisks.map((risk, idx) => (
                    <li key={idx}>{risk}</li>
                  ))}
                </ul>
              </div>

              {/* Career impact */}
              <div className="p-4 rounded-2xl bg-emerald-50/60 border border-emerald-200 text-xs">
                <div className="font-bold text-emerald-900 mb-1">
                  Giá trị ấn tượng với CV & Nhà tuyển dụng:
                </div>
                <p className="text-slate-700">{topic.careerImpact}</p>
              </div>
            </div>
          )}

          {activeTab === 'outline' && topic.thesisOutline && (
            <div className="space-y-4">
              <div className="flex items-center justify-between pb-2 border-b border-slate-100">
                <h3 className="text-sm font-bold text-slate-900">
                  Đề Cương Chi Tiết Khung 5 Chương Tốt Nghiệp Chuẩn Đại Học
                </h3>
                <div className="flex items-center gap-2">
                  <button
                    type="button"
                    onClick={handleCopyOutline}
                    className="flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-50 hover:bg-slate-100 text-xs text-slate-700 border border-slate-200 transition font-bold"
                  >
                    {copied ? <Check className="w-3.5 h-3.5 text-emerald-600" /> : <Copy className="w-3.5 h-3.5" />}
                    <span>{copied ? 'Đã chép' : 'Sao chép văn bản'}</span>
                  </button>
                  <button
                    type="button"
                    onClick={handleDownloadMarkdown}
                    className="flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-xs text-white transition font-bold shadow-xs"
                  >
                    <Download className="w-3.5 h-3.5" />
                    <span>Tải file .MD</span>
                  </button>
                </div>
              </div>

              <div className="space-y-4 text-xs">
                <div className="p-4 bg-slate-50 rounded-2xl border border-slate-200">
                  <h4 className="font-bold text-sky-800 mb-1 text-sm">CHƯƠNG 1: MỞ ĐẦU</h4>
                  <p className="text-slate-700 whitespace-pre-line leading-relaxed">
                    {topic.thesisOutline.chapter1}
                  </p>
                </div>

                <div className="p-4 bg-slate-50 rounded-2xl border border-slate-200">
                  <h4 className="font-bold text-sky-800 mb-1 text-sm">CHƯƠNG 2: CƠ SỞ LÝ THUYẾT</h4>
                  <p className="text-slate-700 whitespace-pre-line leading-relaxed">
                    {topic.thesisOutline.chapter2}
                  </p>
                </div>

                <div className="p-4 bg-slate-50 rounded-2xl border border-slate-200">
                  <h4 className="font-bold text-sky-800 mb-1 text-sm">
                    CHƯƠNG 3: PHÂN TÍCH VÀ THIẾT KẾ HỆ THỐNG
                  </h4>
                  <p className="text-slate-700 whitespace-pre-line leading-relaxed">
                    {topic.thesisOutline.chapter3}
                  </p>
                </div>

                <div className="p-4 bg-slate-50 rounded-2xl border border-slate-200">
                  <h4 className="font-bold text-sky-800 mb-1 text-sm">
                    CHƯƠNG 4: THỰC NGHIỆM VÀ ĐÁNH GIÁ KẾT QUẢ
                  </h4>
                  <p className="text-slate-700 whitespace-pre-line leading-relaxed">
                    {topic.thesisOutline.chapter4}
                  </p>
                </div>

                <div className="p-4 bg-slate-50 rounded-2xl border border-slate-200">
                  <h4 className="font-bold text-sky-800 mb-1 text-sm">
                    CHƯƠNG 5: KẾT LUẬN VÀ HƯỚNG PHÁT TRIỂN
                  </h4>
                  <p className="text-slate-700 whitespace-pre-line leading-relaxed">
                    {topic.thesisOutline.chapter5}
                  </p>
                </div>
              </div>
            </div>
          )}

          {activeTab === 'defense' && (
            <div className="space-y-4">
              <div className="p-4 rounded-2xl bg-purple-50 border border-purple-200 text-xs">
                <h4 className="font-bold text-purple-900 mb-1 flex items-center gap-1.5">
                  <HelpCircle className="w-4 h-4 text-purple-600" />
                  Các câu hỏi phản biện thường gặp từ Hội đồng Bảo vệ Tốt nghiệp
                </h4>
                <p className="text-slate-700">
                  Chuẩn bị kỹ câu trả lời cho các góc hỏi này sẽ giúp bạn ghi điểm tuyệt đối từ giảng viên chấm bài!
                </p>
              </div>

              <div className="space-y-3">
                {(topic.defenseQuestions || []).map((q, idx) => (
                  <div key={idx} className="p-4 bg-slate-50 rounded-2xl border border-slate-200 text-xs space-y-2">
                    <div className="font-bold text-slate-800 flex items-start gap-2">
                      <span className="w-5 h-5 rounded-lg bg-purple-100 text-purple-700 font-bold text-[11px] flex items-center justify-center shrink-0">
                        Q{idx + 1}
                      </span>
                      <span>{q}</span>
                    </div>
                  </div>
                ))}
              </div>
            </div>
          )}

          {activeTab === 'chat' && (
            <div className="flex flex-col h-[400px] bg-slate-50 rounded-2xl border border-slate-200 p-4">
              <div className="flex-1 overflow-y-auto space-y-3 mb-3 pr-2">
                {chatMessages.map(msg => (
                  <div
                    key={msg.id}
                    className={`flex ${msg.sender === 'user' ? 'justify-end' : 'justify-start'}`}
                  >
                    <div
                      className={`max-w-[85%] p-3 rounded-2xl text-xs ${
                        msg.sender === 'user'
                          ? 'bg-sky-600 text-white rounded-br-none shadow-xs'
                          : 'bg-white text-slate-800 border border-sky-100 rounded-bl-none shadow-2xs'
                      }`}
                    >
                      <div className="whitespace-pre-wrap leading-relaxed">{msg.text}</div>
                      <div className="text-[10px] opacity-60 text-right mt-1">{msg.timestamp}</div>
                    </div>
                  </div>
                ))}
                {isSending && (
                  <div className="flex justify-start">
                    <div className="bg-white text-slate-500 p-3 rounded-2xl text-xs animate-pulse border border-slate-200">
                      Cố vấn AI đang soạn câu trả lời...
                    </div>
                  </div>
                )}
              </div>

              <form onSubmit={handleSendMessage} className="flex gap-2">
                <input
                  type="text"
                  placeholder="Đặt câu hỏi cho AI (ví dụ: Cần chuẩn bị dataset nào? Làm sao chia 4 tháng?...)"
                  value={chatInput}
                  onChange={e => setChatInput(e.target.value)}
                  className="flex-1 px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-900 focus:outline-none focus:border-sky-500"
                />
                <button
                  type="submit"
                  disabled={isSending || !chatInput.trim()}
                  className="px-4 py-2.5 bg-sky-600 hover:bg-sky-700 text-white rounded-xl text-xs font-bold transition disabled:opacity-50 flex items-center gap-1.5 shadow-xs cursor-pointer"
                >
                  <Send className="w-3.5 h-3.5" /> Gửi
                </button>
              </form>
            </div>
          )}
        </div>
      </div>
    </div>
  );
};
