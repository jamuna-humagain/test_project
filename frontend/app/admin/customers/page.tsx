"use client";

import { useEffect,useState } from "react";
import { useRouter } from "next/navigation";
import api from "@/lib/api";

interface Customer{
    id:number;
    name:string;
    email:string;
    phone:string | null;
    orders_count:number;
}

const cellStyle: React.CSSProperties = {
    padding:"12px",
    border:"1px solid #e2e8f0",
    textAlign:"left",
};

export default function CustomerPage(){
    const router = useRouter();
    const[customers,setCustomers]=useState<Customer[]>([]);
    const[loading,setLoading] = useState(true);
    const[message,setMessage] = useState("");
    const[successMessage,setSuccessMessage]= useState("");
    const[deletingCustomerId,setDeletingCustomerId] = useState<number |null >(null);
   

    useEffect(() => {
        const fetchCustomers = async () => {
            try{
                const response = await api.get("/admin/customers");
                setCustomers(response.data.data);
            }catch(error){
                console.error("Error fetching customers:",error);
                setMessage("Failed to load customers");
            }finally{
                setLoading(false);
            }
        };
        fetchCustomers();
    },[]);

   const handleDelete = async (customerId: number) => {
  const confirmed = window.confirm(
    "Are you sure you want to delete this customer?"
  );

  if (!confirmed) return;

  setDeletingCustomerId(customerId);
  setMessage("");
  setSuccessMessage("");

  try {
    const response = await api.delete(`/admin/customers/${customerId}`);

    setCustomers((previousCustomers) =>
      previousCustomers.filter(
        (customer) => customer.id !== customerId
      )
    );

    setSuccessMessage(response.data.message);
  } catch (error:any) {
    console.error("Error deleting customer:",error);

    setMessage(
        error.response?.data?.message || "Failed to delete customer"
    );
  } finally {
    setDeletingCustomerId(null);
  }
};

    return(
        <div>
            <h1 style={{fontSize:"28px", fontWeight:"bold",marginBottom:"20px"}}>
                Customer Management
            </h1>
            {successMessage && (
  <p style={{ color: "green", marginBottom: "15px" }}>
    {successMessage}
  </p>
)}

 {loading ? (
     <p>Loading customers...</p>
     ): message ? (
         <p style={{color:"red"}}>{message}</p>
         ):customers.length === 0 ? (
         <p>No customers found.</p>
         ):(
         <div style={{overflowX:"auto"}}>
         <table 
         style={{
            width:"100%",
            borderCollapse:"collapse",
            backgroundColor:"white",
            color:"#1e293b",
             }}>
                <thead>
                    <tr style={{backgroundColor:"#f1f5f9"}}>
                        <th style={cellStyle}>ID</th>
                         <th style={cellStyle}>Name</th>
                         <th style={cellStyle}>Email</th>
                         <th style={cellStyle}>Phone</th>
                         <th style={cellStyle}>Total Orders</th>
                         <th style={cellStyle}>Actions</th>
                          </tr>
                          </thead>
                          <tbody>
                             {customers.map((customer) => (
                                 <tr key={customer.id}>
                                    <td style={cellStyle}>{customer.id}</td>
                                    <td style={cellStyle}>{customer.name}</td>
                                    <td style={cellStyle}>{customer.email}</td>
                                    <td style={cellStyle}>{customer.phone ?? "N/A" }</td>
                                    <td style={cellStyle}>{customer.orders_count}</td>
                                    <td style={cellStyle}>
                                        <button onClick={() => router.push(`/admin/customers/${customer.id}`)} style={{
                                             padding:"8px 12px",
                                             backgroundColor:"#2563eb",
                                             color:"white",
                                             border:"none",
                                             borderRadius:"5px",
                                             cursor:"pointer"
                                              }}>
                                                View Details
                                                 </button>
                                                  <button 
                                                  onClick={() => handleDelete(customer.id)}
                                                  disabled={deletingCustomerId === customer.id}
                                                  style={{
                                                     padding: "8px 12px",
                                                     backgroundColor: "#dc2626",
                                                     color: "white",
                                                     border: "none",
                                                     borderRadius: "5px",
                                                     cursor: "pointer",
                                                     marginLeft: "8px",
                                                      }}>
                                                         {deletingCustomerId === customer.id ? "Deleting..." : "Delete"}
                                                    </button>
                                                     </td>
                                                     </tr>
                                                    ))}
                                                    </tbody>
                                                     </table>
                                                      </div>
                                                     )}
                                                     </div>
                                                      )
}