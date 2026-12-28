// Trải cây danh mục thành danh sách phẳng để đưa vào <select>
// Danh mục con có thêm dấu "— " phía trước cho dễ nhìn
export function flattenCategories(tree) {
  return tree.flatMap((parent) => [
    { id: parent.id, label: parent.name },
    ...(parent.children ?? []).map((child) => ({ id: child.id, label: `— ${child.name}` })),
  ]);
}
