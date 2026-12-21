
"use client";

import { useEffect, useState } from "react";
import api from "@/lib/api";
import { useRouter } from "next/navigation";


interface DashboardStatistics {
  total_categories: number;
  total_products: number;
  total_orders: number;
  total_customers: number;
}

interface RecentOrder {
  id: number;
  customer_id: number;
  total_amounts: string;
  status: "pending" | "processing" | "completed" | "cancelled";
  created_at: string;
  customer?: {
    id: number;
    name: string;
    email: string;
  };
}
export default function AdminDashboard() {
  const router = useRouter();
  const [loading, setLoading] = useState(true);
  const [statistics, setStatistics] = useState<DashboardStatistics | null>(null);
  const [recentOrders, setRecentOrders] = useState<RecentOrder[]>([]);
  const [message, setMessage] = useState("");

  useEffect(() => {
    const fetchDashboardData = async () => {
      try{
        const response = await api.get("/admin/dashboard");
        setStatistics(response.data.data.statistics);
        setRecentOrders(response.data.data.recent_orders);
      }catch(error){
        console.error("Error fetching dashboard",error);
        setMessage("Failed to load dashboard data");
      }finally{
        setLoading(false);
      }
    };

    fetchDashboardData();
  }, []);

  const stats = [
    { title: "Total Products", value: statistics?.total_products ?? 0, icon: "🛍️" },
    { title: "Total Categories", value: statistics?.total_categories ?? 0, icon: "🛍️" },
    { title: "Total Orders", value: statistics?.total_orders ?? 0, icon: "🛍️" },
    { title: "Total Customers", value: statistics?.total_customers, icon: "👩" },
  ];

  return (
    <div style={{ color: "#1e293b" }}>
      <h1>Dashboard</h1>
      <p style={{ color: "#64748b" }}>
        Welcome to your store administration panel.
      </p>

      {loading ? (
        <p>Loading Dashboard...</p>
      ):message ? (
        <p style={{color:"red"}}>{message}</p>
      ):(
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
            boxShadow:"0 2px 8px rgba(0,0,0,0,0.5)",
          }}>
            <div style={{ fontSize: "28px" }}>{stat.icon}</div>
            <p style={{ color: "#64748b" }}>{stat.title}</p>
            <h2>{ stat.value}</h2>
          </div>
        ))}
      </div>
      )
      }

      <section style={{
        backgroundColor: "#ffffff",
        padding: "25px",
        borderRadius: "10px",
        marginTop: "30px",
        boxShadow:"0 2px 8px rgba(0,0,0,0,0.5)",
      }}>
        <h2>Recent Orders</h2>
       {loading ?(
        <p>Loading recent orders...</p>
      ):message ? (
        <p style={{color:"red"}}>{message}</p>
      ):recentOrders.length === 0 ? (
        <p style={{color:"#64748b"}}> No orders available</p>
      ):(
       <div style={{ overflowX: "auto" }}>
            <table
              style={{
                width: "100%",
                borderCollapse: "collapse",
                marginTop: "20px",
                textAlign: "left",
              }}
            >
              <thead>
                <tr style={{ backgroundColor: "#f8fafc" }}>
                  <th style={{ padding: "12px" }}>Order ID</th>
                  <th style={{ padding: "12px" }}>Customer</th>
                  <th style={{ padding: "12px" }}>Total Amount</th>
                  <th style={{ padding: "12px" }}>Status</th>
                  <th style={{ padding: "12px" }}>Date</th>
                </tr>
              </thead>

              <tbody>
                {recentOrders.map((order) => (
                  <tr
                    key={order.id}
                    style={{ borderTop: "1px solid #e2e8f0" }}
                  >
                    <td style={{ padding: "12px" }}>
                   <button 
                   onClick={() => router.push(`/admin/orders/${order.id}`)}
                   style={{
                    background:"none",
                    border:"none",
                    color:"#2563eb",
                    cursor:"pointer",
                    fontWeight:"600"
                   }}>
                    #{order.id}
                   </button>
                    </td>

                    <td style={{ padding: "12px" }}>
                      {order.customer?.name ?? "Unknown"}
                    </td>

                    <td style={{ padding: "12px" }}>
                      Rs. {Number(order.total_amounts).toFixed(2)}
                    </td>

                    <td style={{ padding: "12px" }}>
                      <span
                        style={{
                          padding: "5px 10px",
                          borderRadius: "6px",
                          backgroundColor:
                            order.status === "completed"
                              ? "#dcfce7"
                              : order.status === "cancelled"
                              ? "#fee2e2"
                              : order.status === "processing"
                              ? "#dbeafe"
                              : "#fef3c7",
                          color:
                            order.status === "completed"
                              ? "#166534"
                              : order.status === "cancelled"
                              ? "#991b1b"
                              : order.status === "processing"
                              ? "#1e40af"
                              : "#92400e",
                        }}
                      >
                        {order.status}
                      </span>
                    </td>

                    <td style={{ padding: "12px" }}>
                      {order.created_at.slice(0, 10)}
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        )}
        <div style={{ textAlign: "right", marginTop: "20px" }}>
           <button
            onClick={() => router.push("/admin/orders")}
           style={{
           backgroundColor: "#2563eb",
           color: "#ffffff",
           padding: "10px 18px",
           border: "none",
           borderRadius: "6px",
           cursor: "pointer",
           fontWeight: "600",
          }}>
             View All Orders 
              </button>
              </div>
        
      </section>
    </div>
  );
}

