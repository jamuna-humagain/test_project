"use client";

import Link from "next/link";
import { usePathname } from "next/navigation";

export default function AdminLayout({
    children,
}:{
    children:React.ReactNode;
}){
    const pathname= usePathname();

    const menuItems=[
       { name:"Dashboard",path:"/admin/dashboard"},
       {name:"Categories", path:"/admin/categories"},
       {name:"Products", path:"/admin/products"},
       {name:"Orders", path:"/admin/orders"},
       {name:"Customers", path:"/admin/customers"},

    ];

    return(
        <div style={{
            display:"flex",
            minHeight:"100vh",
            backgroundColor:"#f1f5f9"
        }}>
            <aside style={{
                width:"240px",
                backgroundColor:"#1e293b",
                padding:"25px 20px",
                color:"white"
            }}>
                <h2 style={{marginBottom:"40px"}}>Store Admin</h2>
                {menuItems.map((item) =>(
                    <Link key={item.path}
                    href={item.path}
                    style={{
                        display:"block",
                        padding:"13px",
                        marginBottom:"10px",
                        borderRadius:"6px",
                        textDecoration:"none",
                        color:"white",
                        backgroundColor:   pathname === item.path ? "#334155" : "transparent",
                    }}>
                        {item.name}
                    </Link>
                ))}

            </aside>

            <main style={{
                flex:1,
                padding:"30px",
            }}>
                {children}
            </main>
        </div>
    )
}