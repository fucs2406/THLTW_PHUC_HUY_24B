import Link from "next/link";

export default function NotFound() {
  return (
    <div className="flex min-h-screen flex-col items-center justify-center gap-4">
      <h1 className="text-5xl font-bold text-brand">404</h1>
      <p>Không tìm thấy trang bạn yêu cầu.</p>
      <Link href="/" className="btn">Về trang chủ</Link>
    </div>
  );
}
