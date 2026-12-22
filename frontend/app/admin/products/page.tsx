
"use client";

import { useEffect, useState } from "react";
import api from "@/lib/api";

interface Product {
  id: number;
  name: string;
  description: string | null;
  price: string;
  stock: number;
  image: string | null;
  image_url :string | null;
  status: boolean;
  category?: {
    id: number;
    name: string;
  };
}



export default function ProductsPage() {
  const [products, setProducts] = useState<Product[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");
  const[showForm,setShowForm] = useState(false);
  const[categories,setCategories]=useState<{id:number; name:string}[]>([]);
  const[formData,setFormData] = useState({category_id:"", name:"",description:"", price:"",stock:"",status:"1"});
  const [image, setImage] = useState<File | null>(null);
  const [saving, setSaving] = useState(false);
  const [formMessage, setFormMessage] = useState("");
  const[editingProductId, setEditingProductId]= useState<number | null>(null);
  const [editFormData,setEditFormData] = useState({category_id:"",name:"",description:"",price:"",stock:"",status:"1", });

  const fetchProducts = async () => {
    try {
      setError("");

      const response = await api.get("/admin/products");

      setProducts(response.data.data);
    } catch (error: any) {
      console.error("Product fetching error:", error);

      setError(
        error.response?.data?.message || "Failed to load products."
      );
    } finally {
      setLoading(false);
    }
  };

  const fetchCategories = async () => {
  try {
    const response = await api.get("/customer/categories");
    setCategories(response.data.data);
  } catch (error) {
    console.error("Category fetching error:", error);
  }
};

const handleInputChange = (
  e:React.ChangeEvent<
  HTMLInputElement | HTMLTextAreaElement | HTMLSelectElement
  >
) => {
  const{name,value} = e.target;

  setFormData((previous) => ({
    ...previous,
    [name]:value,
  }));
};

const handleSubmit = async (
  e:React.FormEvent<HTMLFormElement>
)=> {
  e.preventDefault();

  setSaving(true);
  setFormMessage("");

  try{
    const data = new FormData();

    data.append("category_id",formData.category_id);
    data.append("name",formData.name);
    data.append("description",formData.description);
    data.append("price",formData.price);
    data.append("stock",formData.stock);
    data.append("status",formData.status);

    if(image) {
      data.append("image",image);
    }

    const response = await api.post("/admin/products", data);

    setFormMessage(response.data.message);

     setFormData({
      category_id: "",
      name: "",
      description: "",
      price: "",
      stock: "0",
      status: "1",
    });

    setImage(null);

    await fetchProducts();

    setShowForm(false);
  } catch(error:any){
    console.error("product creation error:",error);
    const errors = error.response?.data?.errors;

    if(errors){
      setFormMessage(
        Object.values(errors).flat().join(" ")
      );
    } else{
      setFormMessage(
        error.response?.data?.message || "Failed to create product."
      );
    }
  } finally{
    setSaving(false);
  }

};

const handleEdit = (product:Product) => {
  setEditingProductId(product.id);

   setEditFormData({
    category_id: String(product.category?.id ?? ""),
    name: product.name,
    description: product.description ?? "",
    price: String(product.price),
    stock: String(product.stock),
    status: product.status ? "1" : "0",
  });

  setImage(null);
  setFormMessage("");
  setShowForm(false);
};

const handleUpdate = async(e:React.FormEvent<HTMLFormElement>
) => {
  e.preventDefault();

  if(editingProductId === null )
    return;

  setSaving(true);
  setFormMessage("");

  try{
    const data = new FormData();

    data.append("category_id",editFormData.category_id);
    data.append("name",editFormData.name);
    data.append("description",editFormData.description);
    data.append("price",editFormData.price);
    data.append("stock",editFormData.stock);
    data.append("status",editFormData.status);

    if(image){
      data.append("image",image);
    }

    data.append("_method","PUT");

    const response = await api.post(`/admin/products/${editingProductId}`,data);

    setFormMessage(response.data.message);

    setEditingProductId(null);
    setEditFormData({
      category_id: "",
      name: "",
      description: "",
      price: "",
      stock: "0",
      status: "1",
    });

    setImage(null);

    await fetchProducts();
    
  }catch(error:any){
    console.error("product update error:",error);

    console.log("HTTP status:", error.response?.status);
    console.log("Laravel response",error.response?.data);
    console.log("Validation errors:",error.response?.data?.errors);

    const errors = error.response?.data?.errors;

    if(errors){
      setFormMessage(
        Object.values(errors).flat().join(" ")
      );
    }else{
      setFormMessage(
        error.response?.data?.message || "Failed to update product."
      );
    }
  }finally{
    setSaving(false);
  }
};

const handleDelete = async (productId:number) => {
  const confirmed = window.confirm(
    "Do you really want to delete this product?"
  );

  if(!confirmed) 
    return;

  try{
    const response = await api.delete(`/admin/products/${productId}`);

    alert(response.data.message);

    await fetchProducts();
  } catch(error:any){
    console.error("product deletion error:",error);

    alert(
      error.response?.data?.message || "Failed to delete product."
    );
  }
};

  useEffect(() => {
    fetchProducts();
    fetchCategories();
  }, []);

  const inputStyle: React.CSSProperties = {
  display: "block",
  width: "100%",
  padding: "10px",
  marginTop: "6px",
  border: "1px solid #cbd5e1",
  borderRadius: "6px",
  color: "#1e293b",
  backgroundColor: "white",
  boxSizing: "border-box",
};

  return (
    <div style={{ color: "#1e293b" }}>
      <div style={{
        display: "flex",
        justifyContent: "space-between",
        alignItems: "center",
        marginBottom: "25px",
      }}>
        <div>
          <h1 style={{ margin: 0 }}>Product Management</h1>
          <p style={{ color: "#64748b" }}>
            Manage your store products.
          </p>
        </div>

        <button onClick={() => {
          setShowForm(!showForm);
          setFormMessage("");
        }}
        style={{
          backgroundColor:"#2563eb",
          color:"white",
          padding:"12px 18px",
          border:"none",
          borderRadius:"6px",
          cursor:"pointer",
        }}
        >
          {showForm ? "Cancel" : "+Add Product"}

        </button>

        {/* <button
          style={{
            backgroundColor: "#2563eb",
            color: "white",
            padding: "12px 18px",
            border: "none",
            borderRadius: "6px",
            cursor: "pointer",
          }}
        >
          + Add Product
        </button> */}
      </div>

      {showForm && (
        <section style={{
          backgroundColor:"white",
          padding:"25px",
          borderRadius:"10px",
          marginBottom:"25px",
          color:"#1e293b",
        }}>
          <h2>Add New Product</h2>
          <form onSubmit={handleSubmit}>

            <div style={{marginBottom:"15px"}}>
              <label>Product Name</label>
              <input
              type="text" 
              name="name"
              value={formData.name}
              onChange={handleInputChange}
              required
              style={inputStyle}
              />
            </div>

            <div style={{marginBottom:"15px"}}>
              <label>Catgeory</label>
              <select 
              name="category_id"
              value={formData.category_id}
              onChange={handleInputChange}
              required
              style={inputStyle}
              >
                <option value= "">Select Catgeory</option>

                 {categories.map((category) => (
                    <option key={category.id} value={category.id}>{category.name}</option>
                ))}
              </select>
            </div>

            <div style={{marginBottom:"15px"}}>
              <label>Description</label>
              <textarea
              name="description"
              value={formData.description}
              onChange={handleInputChange}
              style={inputStyle}
              />
            </div>

            <div style={{marginBottom:"15px"}}>
              <label>Price</label>
              <input 
              type="number"
              name="price"
              value={formData.price}
              onChange={handleInputChange}
              min="0"
              step="0.01"
              required
              style={inputStyle}
              />
            </div>

            <div style={{marginBottom:"15px"}}>
              <label>Stock</label>
              <input
              type="number"
              name="stock"
              value={formData.stock}
              onChange={handleInputChange}
              min="0"
              required
              style={inputStyle}
              />

            </div>

            <div style={{marginBottom:"15px"}}>
              <label>Product Image</label>
              <input
              type="file"
              accept="image/*"
              onChange={(e) => setImage(e.target.files?.[0] || null)} 
              style={inputStyle}
              />
            </div>

            <div style={{marginBottom:"15px"}}>
              <label>Status</label>
              <select name="status"
              value={formData.status}
              onChange={handleInputChange}
              style={inputStyle}>
                <option value= "1">Active</option>
                <option value="0">Inactive</option>
              </select>
            </div>

            {formMessage && (
              <p style={{color:"red"}}>{formMessage}</p>
            )}

            <button 
            type="submit"
            disabled={saving}
            style={{
              backgroundColor:"#2563eb",
              color:"white",
              padding:"12px 20px",
              border:"none",
              borderRadius:"6px",
              cursor:"pointer"
            }}>
              {saving ? "Saving...":"Save Product"}

            </button>
 

          </form>

        </section>
      )}

      {editingProductId !== null && (
        <section style={{
          backgroundColor:"white",
          padding:"25px",
          borderRadius:"10px",
          marginBottom:"25px",
          color:"#1e293b",
        }}>
          <h2>Edit Product</h2>
          <form onSubmit={handleUpdate}>
            <div style={{marginBottom:"15px"}}>
              <label>Product Name</label>
              <input 
              type="text"
              name="name"
              value={editFormData.name}
              onChange={(e) => setEditFormData({...editFormData, name: e.target.value,})}
              required
              style={inputStyle}
              />
            </div>

            <div style={{marginBottom:"15px"}}>
              <label>Category</label>
              <select 
              name="category_id"
              value={editFormData.category_id}
              onChange={(e) => setEditFormData({...editFormData, category_id:e.target.value,})}
              required
              style={inputStyle}>
                <option value="">Select Category</option>
                {categories.map((category) => (
                  <option key={category.id} value={category.id}>{category.name}</option>
                ))}
              </select>
            </div>

            <div style={{marginBottom:"15px"}}>
              <label>Description</label>
              <textarea
              name="description"
              value={editFormData.description}
              onChange={(e) => setEditFormData({
                ...editFormData,
                description: e.target.value,
              })}
              style={inputStyle}
              />
            </div>

            <div style={{marginBottom:"15px"}}>
              <label>Price</label>
              <input
              type="number"
              name="price"
              value={editFormData.price}
              onChange={(e) => 
                setEditFormData({
                  ...editFormData,
                  price:e.target.value,
                })
              }
              min="0"
              step="0.01"
              required
              style={inputStyle}
              />
            </div>

            <div style={{marginBottom:"15px"}}>
              <label>Replace product Image(optional)</label>
              <input 
              type="file"
              accept="image/*"
              onChange={(e) => setImage(e.target.files?.[0] || null)}
              style={inputStyle}
              />
            </div>

            <div style={{marginBottom:"15px"}}>
              <label>Status</label>
              <select 
              name="status"
              value={editFormData.status}
              onChange={(e) => setEditFormData({ ...editFormData, status:e.target.value,})}
              style={inputStyle}
              >
                <option value="1">Active</option>
                <option value="2">Inactive</option>
              </select>
            </div>

            {formMessage && (
              <p style={{color:"red"}}>{formMessage}</p>
            )}

            <button 
            type="submit"
            disabled={saving}
            style={{
              backgroundColor:"#2563eb",
              color:"white",
              padding:"12px 20px",
              border:"none",
              borderRadius:"6px",
              cursor:"pointer"
            }}>

              {saving ? "updating..." : "Update Product"}
            </button>

            <button type="button"
            onClick={() => {
              setEditingProductId(null);
              setImage(null);
              setFormMessage("");
            }} 
            style={{
              marginLeft:"10px",
              padding:"12px 20px",
              border:"1px solid #cbd5e1",
              borderRadius:"6px",
              cursor:"pointer",
              backgroundColor:"white",
              color:"#1e293b",
            }}>
              Cancel
            </button>

          </form>

        </section>
      )}



      <section style={{
        backgroundColor: "#ffffff",
        padding: "25px",
        borderRadius: "10px",
        overflowX: "auto",
      }}>
        <h2>All Products</h2>

        {loading ? (
          <p>Loading products...</p>
        ) : error ? (
          <p style={{ color: "red" }}>{error}</p>
        ) : products.length === 0 ? (
          <p>No products found.</p>
        ) : (
          <table style={{
            width: "100%",
            borderCollapse: "collapse",
            textAlign: "left",
            minWidth: "750px",
          }}>
            <thead>
              <tr>
                {["Image", "Name", "Category", "Price", "Stock", "Status","Actions"].map(
                  (heading) => (
                    <th
                      key={heading}
                      style={{
                        padding: "12px",
                        borderBottom: "1px solid #ddd",
                      }}
                    >
                      {heading}
                    </th>
                  )
                )}
              </tr>
            </thead>

            <tbody>
              {products.map((product) => (
                <tr key={product.id}>
                  <td style={{ padding: "12px", borderBottom: "1px solid #eee" }}>
                    {product.image_url ? (
                      <img
                        src={product.image_url}
                        alt={product.name}
                        style={{
                          width: "65px",
                          height: "65px",
                          objectFit: "cover",
                          borderRadius: "6px",
                        }}
                      />
                    ) : (
                      "No Image"
                    )}
                  </td>

                  <td style={{ padding: "12px", borderBottom: "1px solid #eee" }}>
                    {product.name}
                  </td>

                  <td style={{ padding: "12px", borderBottom: "1px solid #eee" }}>
                    {product.category?.name || "Uncategorized"}
                  </td>

                  <td style={{ padding: "12px", borderBottom: "1px solid #eee" }}>
                    Rs. {Number(product.price).toLocaleString()}
                  </td>

                  <td style={{ padding: "12px", borderBottom: "1px solid #eee" }}>
                    {product.stock}
                  </td>

                  <td style={{ padding: "12px", borderBottom: "1px solid #eee" }}>
                    <span style={{
                      color: product.status ? "#15803d" : "#dc2626",
                      fontWeight: "bold",
                    }}>
                      {product.status ? "Active" : "Inactive"}
                    </span>
                  </td>
                  <td style={{
                    padding:"12px",
                    borderBottom:"1px solid #eee",
                  }}>
                    <button 
                    onClick={() => handleEdit(product)}
                    style={{
                      backgroundColor:"#2563eb",
                      color:"white",
                      padding:"8px 12px",
                      border:"none",
                      borderRadius:"5px",
                      cursor:"pointer",

                    }}>
                      Edit

                    </button>
                    <button
                    onClick={() => handleDelete(product.id)}
                    style={{
                      backgroundColor:"#dc2626",
                      color:"white",
                      padding:"8px 12px",
                      border:"none",
                      borderRadius:"5px",
                      cursor:"pointer",
                      marginLeft:"8px",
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
  );
}
