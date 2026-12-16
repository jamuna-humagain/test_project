
"use client";

import { useState } from "react";
import {useRouter} from "next/navigation";
import api from "@/lib/api";


export default function AdminLoginPage() {
  const router = useRouter();

  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const [message, setMessage] = useState("");
  const [loading, setLoading] = useState(false);

  const handleSubmit = async (e: React.FormEvent<HTMLFormElement>) => {
    e.preventDefault();

    setLoading(true);
    setMessage("");

    try {
      const response = await api.post("/admin/login", {
        email,
        password,
      });

      const token = response.data.token;

      if(!token){
        throw new Error("Authentication token was not returned.");
      
      }

      sessionStorage.setItem("admin_token",token);

      setMessage("admin login successful!");

      router.push("/admin/dashboard");
      
    } catch(error:any){
      setMessage(
        error.response?.data?.message ||
        error.message ||
        "Login failed. Please try again."
      );
    }finally{
      setLoading(false);
    }
  };

  //     console.log("Login successful:", response.data);
  //     setMessage("Admin login successful!");
  //   } catch (error: any) {
  //     setMessage(
  //       error.response?.data?.message || "Login failed. Please try again."
  //     );
  //   } finally {
  //     setLoading(false);
  //   }
  // };

  return (
    <main className="min-h-screen flex items-center justify-center bg-gray-100">
      <div className="w-full max-w-md bg-white p-8 rounded-lg shadow-md text-black">
        <h1 className="text-2xl font-bold text-center mb-6">
          Admin Login
        </h1>

        <form onSubmit={handleSubmit} className="space-y-4">
          <div>
            <label className="block mb-1 font-medium text-black">
              Email 
            </label>

            <input
              type="email"
              value={email}
              onChange={(e) => setEmail(e.target.value)}
              placeholder="Enter admin email"
              className="w-full border rounded-md p-2"
              required
            />
          </div>

          <div>
            <label className="block mb-1 font-medium text-black">
              Password
            </label>

            <input
              type="password"
              value={password}
              onChange={(e) => setPassword(e.target.value)}
              placeholder="Enter password"
              className="w-full border rounded-md p-2"
              required
            />
          </div>

          <button
            type="submit"
            disabled={loading}
            className="w-full bg-blue-600 text-white py-2 rounded-md hover:bg-blue-700 disabled:opacity-50"
          >
            {loading ? "Logging in..." : "Login"}
          </button>

          {message && (
            <p className="text-center text-sm mt-3">
              {message}
            </p>
          )}
        </form>
      </div>
    </main>
  );
}
