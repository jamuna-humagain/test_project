
"use client";

import { useEffect, useState } from "react";
import api from "@/lib/api";

interface Category {
  id: number;
  name: string;
  description: string | null;
}

interface Product {
  id: number;
  category_id: number;
  name: string;
  description: string | null;
  price: string;
  stock: number;
  image: string | null;
  category: Category;
}

export default function HomePage() {
  const [categories, setCategories] = useState<Category[]>([]);
  const [products, setProducts] = useState<Product[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");
  const[selectedCategoryId, setSelectedCategoryID]= useState<number | null>(null);

  

  const filteredProducts =
  selectedCategoryId === null
    ? products
    : products.filter(
        (product) => product.category_id === selectedCategoryId
      );

  useEffect(() => {
    const fetchHomeData = async () => {
      try {
        const [categoryResponse, productResponse] = await Promise.all([
          api.get("/customer/categories"),
          api.get("/customer/products"),
        ]);

        

        setCategories(categoryResponse.data.data);
        setProducts(productResponse.data.data);
      } catch (err) {
        console.error("Error fetching homepage data:", err);
        setError("Unable to load products. Please try again later.");
      } finally {
        setLoading(false);
      }
    };

    fetchHomeData();
  }, []);

  return (
    <main style={{ fontFamily: "Arial, sans-serif", color: "#222" }}>
      <nav style={{
        display: "flex",
        justifyContent: "space-between",
        padding: "20px 6%",
        background: "#172554",
        color: "white",
      }}>
        <h2>CUBIT</h2>
        <div style={{ display: "flex", gap: "25px" }}>
          <a href="/" style={{ color: "white" }}>Home</a>
          <a href="/customer/login" style={{ color: "white" }}>Login</a>
          <a href="/cart" style={{ color: "white" }}>Cart</a>
        </div>
      </nav>

      <section style={{
        background: "#eff6ff",
        padding: "65px 20px",
        textAlign: "center",
      }}>
        <h1 style={{ fontSize: "36px" }}>
          Discover the Products
        </h1>
        <p>Explore our latest collection.</p>
      </section>

      
<section
  style={{
    padding: "40px 6%",
    backgroundColor: "#ffffff",
    color: "#222222",
  }}
>
  <h2 style={{ color: "#172554", marginBottom: "20px" }}>
    Shop by Category
  </h2>

  {loading ? (
    <p>Loading categories...</p>
  ) : (
    <div
      style={{
        display: "flex",
        gap: "15px",
        flexWrap: "wrap",
      }}
    >
      {categories.map((category) => (
  <div
    key={category.id}
    onClick={() => setSelectedCategoryID(category.id)}
    style={{
      cursor: "pointer",
      padding: "20px",
      border: "1px solid #ddd",
      borderRadius: "8px",
      backgroundColor:
        selectedCategoryId === category.id ? "#e0f2fe" : "#ffffff",
    }}
  >
    {category.name}
  </div>
))}
    </div>
  )}
</section>

<section
  style={{
    padding: "20px 6% 50px",
    backgroundColor: "#ffffff",
    color: "#222222",
  }}
>
  <h2 style={{ color: "#172554", marginBottom: "20px" }}>
    Featured Products
  </h2>

  {loading && <p>Loading products...</p>}

  {error && <p style={{ color: "red" }}>{error}</p>}

  {!loading && !error && products.length === 0 && (
    <p>No products available.</p>
  )}

  <div
    style={{
      display: "grid",
      gridTemplateColumns: "repeat(auto-fit, minmax(220px, 1fr))",
      gap: "20px",
    }}
  >
    <button
  onClick={() => setSelectedCategoryID(null)}
  style={{
    padding: "10px 20px",
    cursor: "pointer",
    marginBottom: "15px",
  }}
>
  All Products
</button>

   {filteredProducts.map((product) => (
      <div
        key={product.id}
        style={{
          border: "1px solid #dddddd",
          borderRadius: "8px",
          padding: "20px",
          backgroundColor: "#ffffff",
          color: "#222222",
        }}
      >

        <div style={{
           height: "150px",
           backgroundColor: "#f1f5f9",
           display: "flex",
           alignItems: "center",
           justifyContent: "center",
           marginBottom: "15px",
           color: "#64748b",
           overflow: "hidden",
        }}>
        {product.image ? (
    <img
      src={`http://127.0.0.1:8000/storage/${product.image}`}
      alt={product.name}
      onError={(e)=>{
        e.currentTarget.style.display= "none";
      }}
      style={{
        width: "100%",
        height: "100%",
        objectFit: "contain",
      }}
    />
  ) : (
    "No Image"
  )}
</div>
        {/* <div
          style={{
            height: "150px",
            backgroundColor: "#f1f5f9",
            display: "flex",
            alignItems: "center",
            justifyContent: "center",
            marginBottom: "15px",
            color: "#64748b",
          }}
        >
          No Image
        </div> */}

        <h3>{product.name}</h3>
        <p>{product.category?.name}</p>
        <p>{product.description}</p>

        <strong>
          Rs. {Number(product.price).toLocaleString("en-IN")}
        </strong>

        <p>Stock: {product.stock}</p>
      </div>
    ))}
  </div>
</section>


      <footer style={{
        background: "#172554",
        color: "white",
        textAlign: "center",
        padding: "20px",
      }}>
        <p> 2026 CUBIT. All rights reserved.</p>
      </footer>
    </main>
  );
}
