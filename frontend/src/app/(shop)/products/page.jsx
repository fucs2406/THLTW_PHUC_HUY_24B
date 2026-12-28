import { products, categories, brands } from "@/data/mock";
import { paginate } from "@/lib/paginate";
import FilterSidebar from "@/components/shop/FilterSidebar";
import ProductGrid from "@/components/shop/ProductGrid";
import Pagination from "@/components/ui/Pagination";

export const metadata = { title: "Sản phẩm" };

const PER_PAGE = 8;

// Lọc dữ liệu tĩnh theo tham số trên URL (buổi sau: API làm việc này)
function filterProducts({ q, category, brand, price, sort }) {
  let list = products.filter((p) => p.status === 1);

  if (q) list = list.filter((p) => p.name.toLowerCase().includes(q.toLowerCase()));
  if (category) {
    const cat = categories.find((c) => c.slug === category);
    list = list.filter((p) => p.category_id === cat?.id);
  }
  if (brand) {
    const br = brands.find((b) => b.slug === brand);
    list = list.filter((p) => p.brand_id === br?.id);
  }
  if (price) {
    const [min, max] = price.split("-").map((v) => (v ? Number(v) : null));
    list = list.filter((p) => {
      const value = p.sale_price ?? p.price;
      return (min === null || value >= min) && (max === null || value <= max);
    });
  }

  const effective = (p) => p.sale_price ?? p.price;
  if (sort === "price_asc") list = [...list].sort((a, b) => effective(a) - effective(b));
  else if (sort === "price_desc") list = [...list].sort((a, b) => effective(b) - effective(a));
  else list = [...list].sort((a, b) => b.id - a.id);

  return list;
}

export default async function ProductsPage({ searchParams }) {
  const query = await searchParams;
  const { page, ...filters } = query;
  const { data, meta } = paginate(filterProducts(filters), page, PER_PAGE);
  const category = categories.find((c) => c.slug === filters.category);
  const title = filters.q ? `Kết quả cho "${filters.q}"` : category?.name ?? "Tất cả sản phẩm";

  return (
    <div className="grid gap-6 md:grid-cols-[240px_1fr]">
      <aside><FilterSidebar query={query} /></aside>
      <section>
        <div className="mb-4 flex items-center justify-between">
          <h1 className="text-xl font-semibold">{title}</h1>
          <span className="text-sm text-gray-500">{meta.total} sản phẩm</span>
        </div>
        <ProductGrid products={data} />
        <Pagination meta={meta} basePath="/products" query={filters} />
      </section>
    </div>
  );
}
