"use client";

import { useEffect,useState } from "react";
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
    const[customers,setCustomers]=useState<Customer[]>([]);
    const[loading,setLoading] = useState(true);
    const[message,setMessage] = useState("");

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

    return(
        <div>
            <h1 style={{fontSize:"28px", fontWeight:"bold",marginBottom:"20px"}}>
                Customer Management
            </h1>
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
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            )
            }
        </div>
    )
}