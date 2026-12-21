"use client";

import { Suspense,useEffect,useState } from "react";
import { useParams,useRouter } from "next/navigation";
import api from "@/lib/api";

interface OrderItem{
    id:number;
    product_name:string | null;
    quantity:number;
    price:string;
}

interface CustomerOrder{
    id:number;
    total_amounts:string;
    status:string;
    created_at:string;
    order_items:OrderItem[];
}

interface CustomerDetails{
    id:number;
    name:string;
    email:string;
    phone:string |null;
    orders:CustomerOrder[];
}

function CustomerDetailsContent(){
    const params = useParams();
    const router = useRouter();
    const id = params.id;

    const [customer,setCustomer]=useState<CustomerDetails | null >(null);
    const[loading,setLoading]=useState(true);
    const[message,setMessage]=useState("");

    useEffect(() =>{
        const fetchCustomer = async() =>{
            try{
                const response = await api.get(`/admin/customers/${id}`);
                setCustomer(response.data.data);
            }catch(error){
                console.error("Error fetching customer:",error);
                setMessage("Failed to load customer details");
            }finally{
                setLoading(false);
            }
        };
        fetchCustomer();
    },[id]);

    if(loading)
        return <p>Loading customer details...</p>;

    if(message || !customer){
        return <p>{message || "Customer not found."}</p>;

    }

    return(
        <main style={{backgroundColor:"gray"}}>
        <div>
            <button onClick={() => router.push("/admin/customers")}
                style={{
                    padding:"10px 16px",
                    backgroundColor:"#334155",
                    color:"white",
                    border:"none",
                    borderRadius:"6px",
                    cursor:"pointer",
                    marginBottom:"20px",
                }}>
                    Back to customers
            </button>

            <h1 style={{fontSize:"28px",fontWeight:"bold",marginBottom:"20px"}}>
                Customer Details #{customer.id}
            </h1>

            <div style={{
                backgroundColor:"white",
                color:"#1e293b",
                padding:"20px",
                border:"1px solid #e2e8f0",
                borderRadius:"8px",
                marginBottom:"25px",
            }}>
                <h2 style={{fontSize:"20px",fontWeight:"bold",marginBottom:"12px"}}>
                    Customer Information
                </h2>
                <p>Name:{customer.name}</p>
                <p>Email:{customer.email}</p>
                <p>Phone:{customer.phone ?? "N/A"}</p>
                <p>Total Orders:{customer.orders.length}</p>
            </div>
            <h2 style={{fontSize:"22px",fontWeight:"bold",marginBottom:"15px"}}>
                Order History
            </h2>
            {customer.orders.length === 0 ?(
                <p>This customer has not placed any orders.</p>
                ):(
                    customer.orders.map((order) => (
                        <div key={order.id}
                        style={{
                            backgroundColor:"white",
                            color:"#1e293b",
                            padding:"20px",
                            border:"1px solid #e2e8f0",
                            borderRadius:"8px",
                            marginBottom:"15px",

                        }}>
                            <h3>Order{order.id}</h3>
                            <p>Status:{order.status}</p>
                            <p>Date:{order.created_at.slice(0,10)}</p>
                            <p>Total:Rs.{order.total_amounts}</p>

                            <h4 style={{marginTop:"15px", fontWeight:"bold"}}>
                                Products
                            </h4>
                           {order.order_items.map((item) => (
                            <div key={item.id} style={{marginBottom:"8px"}}>
                                {item.product_name ?? "Unknown Product"}
                                <p>Quantity:{item.quantity}</p>
                                <p>Unit Price:Rs.{item.price}</p>
                                <p>Subtotal:Rs.{(Number(item.price) * item.quantity).toFixed(2)}</p>
                                </div>
                            ))}

                        </div>
                    ))
                )}
        </div>
        </main>
    )
}

export default function CustomerDetailPage(){
    return(
        <Suspense fallback={<p>Loading customer details...</p>}>
            <CustomerDetailsContent/>
        </Suspense>
    )
}
