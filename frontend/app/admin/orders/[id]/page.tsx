
"use client";

import { Suspense, useEffect, useState } from "react";
import { useParams,useRouter } from "next/navigation";
import api from "@/lib/api";

interface OrderItem{
    id:number;
    product_id:number;
    product_name:string | null;
    quantity: number;
    price:string;
    product?:{
        id:number;
        name:string;
    }| null;
}

interface OrderDetails{
    id:number;
    customer_id:number;
    total_amounts:string;
    status:"pending" |"processing"| "completed"|"cancelled";
    created_at:string;
    customer?:{
        id:number;
        name:string;
        email:string;
        phone:string |null;
    } | null;
    order_items:OrderItem[];
}

function OrderDetailsContent() {
    const router = useRouter();
  const params = useParams();
  const id = params.id;

  const [order, setOrder] = useState<OrderDetails | null>(null);
  const [loading, setLoading] = useState(true);
  const [message, setMessage] = useState("");

  useEffect(() => {
    const fetchOrder = async () => {
      try {
        const response = await api.get(`/admin/orders/${id}`);
        setOrder(response.data.data);
      } catch (error) {
        console.error("Error fetching order details:", error);
        setMessage("Failed to load order details.");
      } finally {
        setLoading(false);
      }
    };

    fetchOrder();
  }, [id]);

  if (loading) {
    return <p>Loading order details...</p>;
  }

  if (message || !order) {
    return <p>{message || "Order not found."}</p>;
  }

  return (
    <div>
        <button onClick={() => router.push("/admin/orders")}
         style={{
            padding:"10px 16px",
            backgroundColor:"#334155",
            color:"white",
            border:"none",
            borderRadius:"6px",
            cursor:"pointer",
            marginBottom:"20px"
        }}> 
        Back to orders
        </button>
      <h1 style={{fontSize:"28px", fontWeight:"bold", marginBottom:"20px"}}>Order Details #{order.id}</h1>
      
      <div style={{backgroundColor:"white",padding:"20px",borderRadius:"8px",border:"1px solid #e2e8f0",color:"#1e293b",marginBottom:"25px"}}>
        
        <h2 style={{fontSize:"20px",fontWeight:"bold", marginBottom:"12px"}}>Customer Information</h2>

        <p>Name:{order.customer?.name ?? "Unknown"}</p>

        <p>Email:{order.customer?.email ?? "N/A"}</p>

        <p>Phone:{order.customer?.phone ?? "N/A"}</p>

        <hr style={{margin:"15px 0"}}/>

        <h2 style={{fontSize:"20px", fontWeight:"bold",marginBottom:"12px"}}>Order Information</h2>

        <p>Status:{order.status}</p>

        <p> Order Date: {order.created_at.slice(0, 10)}</p>
        
        <p>Total:Rs.{order.total_amounts}</p>
      </div>
      <h2 style={{marginTop:"25px"}}>Order Items</h2>
      <table
      style={{
        width:"100%",
        borderCollapse:"collapse",
        marginTop:"15px",
        backgroundColor:"white",
        color:"#1e293b",
      }}>
        <thead>
            <tr style={{backgroundColor:"#f1f5f9"}}>
                <th style={{padding:"12px", border:"1px solid #e2e8f0"}}>Product</th>
                <th style={{padding:"12px", border:"1px solid #e2e8f0"}}>Quantity</th>
                <th style={{padding:"12px", border:"1px solid #e2e8f0"}}>Unit Price</th>
                <th style={{padding:"12px",border:"1px solid #e2e8f0"}}>Subtotal</th>
            </tr>
        </thead>

        <tbody>
            {order.order_items.map((item) => (
                <tr key={item.id}>
                    <td style={{padding:"12px", border:"1px solid #e2e8f0"}}>{item.product_name ?? item.product?.name?? "Unknown"}</td>
                    <td style={{padding:"12px", border:"1px solid #e2e8f0"}}>{item.quantity}</td>
                    <td style={{padding:"12px", border:"1px solid #e2e8f0"}}>Rs.{item.price}</td>
                    <td style={{padding:"12px", border:"1px solid #e2e8f0"}}>Rs.{(Number(item.price) * item.quantity).toFixed(2)}</td>

                </tr>
            ))}
        </tbody>

      </table>
    </div>
  );
}

export default function OrderDetailsPage() {
  return (
    <Suspense fallback={<p>Loading order details...</p>}>
      <OrderDetailsContent />
    </Suspense>
  );
}
