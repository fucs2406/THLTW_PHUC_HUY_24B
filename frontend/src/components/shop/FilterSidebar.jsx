import Link from "next/link";
import { categories, brands } from "@/data/mock";

// Form GET: giá trị chọn sẽ nằm trên URL, trang /products đọc qua searchParams
export default function FilterSidebar({ query }) {
  return (
    <form action="/products" className="space-y-5 rounded-lg border bg-white p-4 text-sm">
      {query.q && <input type="hidden" name="q" value={query.q} />}

      <div>
        <p className="mb-2 font-semibold">Danh mục</p>
        <select name="category" defaultValue={query.category ?? ""} className="input">
          <option value="">Tất cả</option>
          {categories.map((c) => <option key={c.id} value={c.slug}>{c.name}</option>)}
        </select>
      </div>

      <div>
        <p className="mb-2 font-semibold">Thương hiệu</p>
        <select name="brand" defaultValue={query.brand ?? ""} className="input">
          <option value="">Tất cả</option>
          {brands.filter((b) => b.status === 1).map((b) => <option key={b.id} value={b.slug}>{b.name}</option>)}
        </select>
      </div>

      <div>
        <p className="mb-2 font-semibold">Mức giá</p>
        <select name="price" defaultValue={query.price ?? ""} className="input">
          <option value="">Tất cả</option>
          <option value="0-5000000">Dưới 5 triệu</option>
          <option value="5000000-20000000">5 – 20 triệu</option>
          <option value="20000000-">Trên 20 triệu</option>
        </select>
      </div>

      <div>
        <p className="mb-2 font-semibold">Sắp xếp</p>
        <select name="sort" defaultValue={query.sort ?? ""} className="input">
          <option value="">Mới nhất</option>
          <option value="price_asc">Giá tăng dần</option>
          <option value="price_desc">Giá giảm dần</option>
        </select>
      </div>

      <div className="flex gap-2">
        <button className="btn flex-1">Lọc</button>
        <Link href="/products" className="btn-outline">Xóa lọc</Link>
      </div>
    </form>
  );
}
