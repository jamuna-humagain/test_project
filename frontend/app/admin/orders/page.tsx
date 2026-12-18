
"use client";

import { useEffect, useState } from "react";
import { useRouter } from "next/navigation";
import api from "@/lib/api";

interface Order {
  id: number;
  customer_id: number;
  total_amounts: string;
  status: "pending" | "processing" | "completed" | "cancelled";
  created_at: string;
  customer?: {
    id: number;
    name: string;
    email: string;
    phone: string | null;
  };
  order_items: {
    id: number;
    product_id: number;
    product_name: string | null;
    quantity: number;
    price: string;
  }[];
}

const cellStyle: React.CSSProperties = {
  padding: "12px",
  border: "1px solid #e2e8f0",
  textAlign: "left",
};

export default function OrdersPage() {
  const [orders, setOrders] = useState<Order[]>([]);
  const [loading, setLoading] = useState(true);
  const [message, setMessage] = useState("");
  const [updatingOrderId, setUpdatingOrderId] = useState<number | null>(null);
  const [successMessage, setSuccessMessage] = useState("");
  const router = useRouter();

  useEffect(() => {
    const fetchOrders = async () => {
      try {
        const response = await api.get("/admin/orders");
        setOrders(response.data.data);
      } catch (error) {
        console.error("Error fetching orders", error);
        setMessage("Failed to load orders.");
      } finally {
        setLoading(false);
      }
    };

    fetchOrders();
  }, []);

  const handleStatusUpdate = async (
    orderId: number,
    newStatus: Order["status"]
  ) => {
    setUpdatingOrderId(orderId);
    setMessage("");
    setSuccessMessage("");

    try {
      const response = await api.put(`/admin/orders/${orderId}`, {
        status: newStatus,
      });

      setOrders((previousOrders) =>
        previousOrders.map((order) =>
          order.id === orderId
            ? { ...order, status: newStatus }
            : order
        )
      );

      setSuccessMessage(response.data.message);
    } catch (error) {
      console.error("Error updating order status", error);
      setMessage("Failed to update order status.");
    } finally {
      setUpdatingOrderId(null);
    }
  };

  return (
    <div>
      <h1
        style={{
          fontSize: "28px",
          fontWeight: "bold",
          marginBottom: "20px",
        }}
      >
        Order Management
      </h1>

      {successMessage && (
        <p style={{ color: "green", marginBottom: "15px" }}>
          {successMessage}
        </p>
      )}

      {message && (
        <p style={{ color: "red", marginBottom: "15px" }}>
          {message}
        </p>
      )}

      {loading ? (
        <p>Loading orders...</p>
      ) : message ? (
        <p>{message}</p>
      ) : orders.length === 0 ? (
        <p>No orders found.</p>
      ) : (
        <div style={{ overflowX: "auto" }}>
          <table
            style={{
              width: "100%",
              borderCollapse: "collapse",
              backgroundColor: "white",
              color: "#1e293b",
            }}
          >
            <thead>
              <tr style={{ backgroundColor: "#f1f5f9" }}>
                <th style={cellStyle}>Order ID</th>
                <th style={cellStyle}>Customer</th>
                <th style={cellStyle}>Email</th>
                <th style={cellStyle}>Total Amount</th>
                <th style={cellStyle}>Status</th>
                <th style={cellStyle}>Date</th>
                <th style={cellStyle}>Update Status</th>
                <th style={cellStyle}>Actions</th>
              </tr>
            </thead>

            <tbody>
              {orders.map((order) => (
                <tr key={order.id}>
                  <td style={cellStyle}>#{order.id}</td>
                  <td style={cellStyle}>
                    {order.customer?.name ?? "Unknown"}
                  </td>
                  <td style={cellStyle}>
                    {order.customer?.email ?? "N/A"}
                  </td>
                  <td style={cellStyle}>
                    Rs. {order.total_amounts}
                  </td>
                  <td style={cellStyle}>{order.status}</td>
                  <td style={cellStyle}>
                    {order.created_at.slice(0, 10)}
                  </td>
                  <td style={cellStyle}>
                    <select
                      value={order.status}
                      onChange={(e) =>
                        handleStatusUpdate(
                          order.id,
                          e.target.value as Order["status"]
                        )
                      }
                      disabled={updatingOrderId === order.id}
                      style={{
                        padding: "8px",
                        border: "1px solid #cbd5e1",
                        borderRadius: "5px",
                      }}
                    >
                      <option value="pending">Pending</option>
                      <option value="processing">Processing</option>
                      <option value="completed">Completed</option>
                      <option value="cancelled">Cancelled</option>
                    </select>

                    {updatingOrderId === order.id && (
                      <span> Updating...</span>
                    )}
                  </td>
                  <td style={cellStyle}>
                    <button onClick={() => router.push(`/admin/orders/${order.id}`)}
                    style={{
                        padding:"8px 12px",
                        backgroundColor:"#2563eb",
                        color:"white",
                        border:"none",
                        borderRadius:"5px",
                        cursor:"pointer"
                    }}
                        >
                            View Details
                    </button>
                    
                  </td>
                 
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      )}
    </div>
  );
}
