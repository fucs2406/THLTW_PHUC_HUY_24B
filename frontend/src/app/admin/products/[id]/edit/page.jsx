import PageHeader from "@/components/admin/PageHeader";
import ProductForm from "@/components/admin/ProductForm";

export const metadata = { title: "Sửa sản phẩm" };

export default async function EditProductPage({ params }) {
  const { id } = await params;
  return (
    <div>
      <PageHeader title={`Sửa sản phẩm #${id}`} />
      <ProductForm productId={id} />
    </div>
  );
}
