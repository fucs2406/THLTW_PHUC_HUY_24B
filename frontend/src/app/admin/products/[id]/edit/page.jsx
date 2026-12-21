import { notFound } from "next/navigation";
import { getProductById } from "@/data/mock";
import PageHeader from "@/components/admin/PageHeader";
import ProductForm from "@/components/admin/ProductForm";

export const metadata = { title: "Sửa sản phẩm" };

export default async function EditProductPage({ params }) {
  const { id } = await params;
  const product = getProductById(id);
  if (!product) notFound();

  return (
    <div>
      <PageHeader title={`Sửa sản phẩm #${product.id}`} />
      <ProductForm product={product} />
    </div>
  );
}
