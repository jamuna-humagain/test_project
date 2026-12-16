
"use client";

import { useEffect, useState } from "react";
import api from "@/lib/api";

interface Category {
  id: number;
  name: string;
  description?: string | null;
}

export default function CategoriesPage() {
  const [categories, setCategories] = useState<Category[]>([]);
  const [name, setName] = useState("");
  const [description, setDescription] = useState("");
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");
  const [success, setSuccess] = useState("");

  const fetchCategories = async () => {
    try {
      const response = await api.get("/customer/categories");
      setCategories(response.data.data);
    } catch (error) {
      console.error(error);
      setError("Failed to load categories.");
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    fetchCategories();
  }, []);

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();

    setError("");
    setSuccess("");

    try {
      await api.post("/admin/categories", {
        name,
        description,
      });

      setName("");
      setDescription("");
      setSuccess("Category added successfully.");

      fetchCategories();
    } catch (error: any) {
      setError(
        error.response?.data?.message || "Failed to add category."
      );
    }
  };


  const handleEdit = async (category: Category) => {
    const newName = window.prompt("Enter new category name:", category.name);

    if(!newName || !newName.trim()){
        return;
    }
    try{
        await api.put(`/admin/categories/${category.id}`,{
            name: newName.trim(),
            description: category.description ?? "",
        });

        setSuccess("Category added successfully.")
        setError("");
        fetchCategories();
    } catch (error:any){
        setError(

            error.response?.data?.message || "Failed to update category."
        );
  }
};

const handleDelete = async (categoryId: number) => {
    const confirmed = window.confirm(
        "Do you want to delete this category?"
    );

    if(!confirmed){
        return;
    }
    try{
        await api.delete(`/admin/categories/${categoryId}`);

        setSuccess("Category deleted successfully.");
        setError("");
        fetchCategories();
    }catch(error:any){
        setError(error.response?.data?.message || "Failed to delete category.");
    }
};


  return (
    <main style={{backgroundColor:"gray"}}>
    <div style={{ color: "#1e293b" }}>
      <h1>Category Management</h1>
      <p style={{ color: "#64748b" }}>
        Manage your store categories here.
      </p>

     
      <form
        onSubmit={handleSubmit}
        style={{
          backgroundColor: "#ffffff",
          padding: "25px",
          borderRadius: "10px",
          marginTop: "25px",
          marginBottom: "30px",
        }}
      >
        <h2>Add New Category</h2>

        <input
          type="text"
          placeholder="Category name"
          value={name}
          onChange={(e) => setName(e.target.value)}
          required
          style={{
            width: "100%",
            padding: "12px",
            marginBottom: "15px",
            border: "1px solid #cbd5e1",
            borderRadius: "6px",
          }}
        />

        <textarea
          placeholder="Category description"
          value={description}
          onChange={(e) => setDescription(e.target.value)}
          style={{
            width: "100%",
            padding: "12px",
            marginBottom: "15px",
            border: "1px solid #cbd5e1",
            borderRadius: "6px",
          }}
        />

        <button
          type="submit"
          style={{
            backgroundColor: "#2563eb",
            color: "white",
            padding: "12px 20px",
            border: "none",
            borderRadius: "6px",
            cursor: "pointer",
          }}
        >
          Add Category
        </button>
      </form>

      {error && <p style={{ color: "red" }}>{error}</p>}
      {success && <p style={{ color: "green" }}>{success}</p>}

     
      <section style={{
        backgroundColor: "#ffffff",
        padding: "25px",
        borderRadius: "10px",
      }}>
        <h2>All Categories</h2>

        {loading ? (
          <p>Loading categories...</p>
        ) : categories.length === 0 ? (
          <p>No categories found.</p>
        ) : (
          <table style={{
            width: "100%",
            borderCollapse: "collapse",
            textAlign: "left",
          }}>
            <thead>
              <tr>
                <th style={{ padding: "12px", borderBottom: "1px solid #ddd" }}>ID</th>
                <th style={{ padding: "12px", borderBottom: "1px solid #ddd" }}>Name</th>
                <th style={{ padding: "12px", borderBottom: "1px solid #ddd" }}>Description</th>
                <th style={{padding:"12px", borderBottom:"1px solid #ddd"}}>Actions</th>
              </tr>
            </thead>

            <tbody>
              {categories.map((category) => (
                <tr key={category.id}>
                  <td style={{ padding: "12px", borderBottom: "1px solid #eee" }}>
                    {category.id}
                  </td>
                  <td style={{ padding: "12px", borderBottom: "1px solid #eee" }}>
                    {category.name}
                  </td>
                  <td style={{ padding: "12px", borderBottom: "1px solid #eee" }}>
                    {category.description || "—"}
                  </td>
                  <td style={{padding:"12px"}}>
                      <button onClick={() => handleEdit(category)} style={{
                        backgroundColor:"#2563eb",
                        color:"white",
                        padding:"8px 14px",
                        border:"none",
                        borderRadius:"5px",
                        cursor:"pointer",
                        marginRight:"8px"
                      }}>
                        Edit
                         </button>
                      <button onClick={() => handleDelete(category.id)}
                        style={{
                            backgroundColor:"#dc2626",
                            color:"white",
                            padding:"8px 14px",
                            border:"none",
                            borderRadius:"5px",
                            cursor:"pointer",
                            marginRight:"8px"
                        }}>
                            Delete
                            </button>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        )}
      </section>
    </div>
    </main>
  );
}
