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
