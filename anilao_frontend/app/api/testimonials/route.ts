import { type NextRequest, NextResponse } from "next/server";

export async function POST(request: NextRequest) {
  try {
    const body = await request.json();
    const token = request.headers.get("authorization")?.replace("Bearer ", "");

    const API_URL = process.env.NEXT_PUBLIC_API_URL;

    console.log("Creating testimonial via API route");
    console.log("API URL:", API_URL);

    const response = await fetch(`${API_URL}/testimonials`, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
        ...(token && { Authorization: `Bearer ${token}` }),
      },
      body: JSON.stringify(body),
    });

    const data = await response.json();

    if (!response.ok) {
      return NextResponse.json(
        { message: data.message || "Failed to create testimonial" },
        { status: response.status }
      );
    }

    return NextResponse.json({
      success: true,
      message: "Testimonial created successfully",
      data: data.data,
    });
  } catch (error) {
    console.error("Create testimonial error:", error);
    return NextResponse.json(
      { message: "Internal server error" },
      { status: 500 }
    );
  }
}
