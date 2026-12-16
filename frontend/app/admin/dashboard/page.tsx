"use client";

import { useEffect, useState } from "react";
import api from "@/lib/api";
import { title } from "process";

interface Category {
  id: number;
  name: string;
}

interface Product {
  id: number;
  name: string;
}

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

        const categories: Category[] = categoryResponse.data.data;
        const products: Product[] = productResponse.data.data;

        setTotalCategories(categories.length);
        setTotalProducts(products.length);
      } catch (error) {
        console.error("Failed to fetch dashboard data:", error);
      } finally {
        setLoading(false);
      }
    };

    fetchDashboardData();
  }, []);

  const stats =[
    {
        title:"Total Products",
        value: totalProducts,
        icon:"🛍️"
        
    },
    {
        title:"Total Categories",
        value:totalCategories,
        icon:"🛍️"
    },
    {
        title:"Total Orders",
        value:"--",
        icon:"🛍️"
    },
    {
        title:"Total Customers",
        value:"--",
        icon:"👩"
    },

  ];

  return(
    <div style={{
        display:"flex",
        minHeight:"100vh",
        backgroundColor:"#f1f5f9",
        color:"#1e293b",
        fontFamily:"Arial, sans-serif"
    }}>

        <aside style={{
            width:"240px",
            backgroundColor:"#1e293b",
            color:"white",
            padding:"25px 20px",
        }}>

            <h2 style={{marginBottom:"40px"}}>StoreAdmin</h2>
            <div style={{display:"grid", gap:"25px"}}>
                <p style={{color:"#ffffff", fontWeight:"bold"}}>Dashboard</p>
                <p style={{color:"#cbd5e1"}}>Categories</p>
                <p style={{color:"#cbd5e1"}}>Products</p>
                <p style={{color:"#cbd5e1"}}>Orders</p>
                <p style={{color:"#cbd5e1"}}>Customers</p>

            </div>
        </aside>

        <main style={{
            flex:1,
            padding:"30px"
        }}>
            <header style={{
                display:"flex",
                justifyContent:"space-between",
                alignItems:"center",
                marginBottom:"30px",
            }}>
                <div>
                    <h1 style={{margin:0}}>Dashboard</h1>
                    <p style={{color:"#64748b"}}>Welcome to store administration panel</p>
                </div>

                <span style={{
                    backgroundColor:"#ffffff",
                    padding:"10px 18px",
                    borderRadius:"8px"
                }}>
                    Administrator
                </span>
            </header>

            <div style={{
                 display: "grid",
                 gridTemplateColumns: "repeat(auto-fit, minmax(200px, 1fr))",
                 gap: "20px",
            }}>
                {stats.map((stat)=> (
                    <div key={stat.title}
                    style={{
                        backgroundColor:"#ffffff",
                        padding:"25px",
                        borderRadius: "10px",
                        boxShadow: "0 2px 8px rgba(0,0,0,0.05)",
                    }}>

                        <div style={{fontSize:"28px"}}>{stat.icon}  </div>
                        <p style={{color:"#64748b"}}>{stat.title}</p>
                        <h2 style={{fontSize:"30px", margin:0}}>
                            {loading ? "loading...":stat.value}
                        </h2>
                    </div>
                ))}

            </div>

            <section style={{
                backgroundColor:"#ffffff",
                padding:"25px",
                borderRadius:"10px",
                marginTop:"30px",
            }}>
                <h2>Recent Activity</h2>
                <p style={{color:"#64748b"}}>Your recent activities will appear here</p>

            </section>

        </main>


    </div>
  )

}