
"use client";

import { useEffect, useState } from "react";
import api from "@/lib/api";

export default function AdminDashboard() {
  const [totalCategories, setTotalCategories] = useState(0);
  const [totalProducts, setTotalProducts] = useState(0);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    const fetchDashboardData = async () => {
      try {
        const [categoryResponse, productResponse] = await Promise.all([
          api.get("/customer/categories"),
          api.get("/customer/products"),
        ]);

        setTotalCategories(categoryResponse.data.data.length);
        setTotalProducts(productResponse.data.data.length);
      } catch (error) {
        console.error(error);
      } finally {
        setLoading(false);
      }
    };

    fetchDashboardData();
  }, []);

  const stats = [
    { title: "Total Products", value: totalProducts, icon: "🛍️" },
    { title: "Total Categories", value: totalCategories, icon: "🛍️" },
    { title: "Total Orders", value: "--", icon: "🛍️" },
    { title: "Total Customers", value: "--", icon: "👩" },
  ];

  return (
    <div style={{ color: "#1e293b" }}>
      <h1>Dashboard</h1>
      <p style={{ color: "#64748b" }}>
        Welcome to your store administration panel.
      </p>

      <div style={{
        display: "grid",
        gridTemplateColumns: "repeat(auto-fit, minmax(200px, 1fr))",
        gap: "20px",
        marginTop: "30px",
      }}>
        {stats.map((stat) => (
          <div key={stat.title} style={{
            backgroundColor: "#ffffff",
            padding: "25px",
            borderRadius: "10px",
          }}>
            <div style={{ fontSize: "28px" }}>{stat.icon}</div>
            <p style={{ color: "#64748b" }}>{stat.title}</p>
            <h2>{loading ? "Loading..." : stat.value}</h2>
          </div>
        ))}
      </div>

      <section style={{
        backgroundColor: "#ffffff",
        padding: "25px",
        borderRadius: "10px",
        marginTop: "30px",
      }}>
        <h2>Recent Activity</h2>
        <p style={{ color: "#64748b" }}>
          Recent store activities will appear here.
        </p>
      </section>
    </div>
  );
}
