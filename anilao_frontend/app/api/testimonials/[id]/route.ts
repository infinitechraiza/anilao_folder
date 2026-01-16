import { type NextRequest, NextResponse } from "next/server";

const API_URL = process.env.NEXT_PUBLIC_API_URL;

async function parseLaravelResponse(response: Response) {
  const contentType = response.headers.get("content-type");

  if (response.status === 401) {
    return {
      status: 401,
      body: { success: false, message: "Unauthorized" },
    };
  }

  if (!contentType?.includes("application/json")) {
    const text = await response.text();
    console.error("Laravel returned non-JSON:", text);

    return {
      status: 500,
      body: { success: false, message: "Invalid backend response" },
    };
  }

  const data = await response.json();
  return { status: response.status, body: data };
}

export async function PUT(
  request: NextRequest,
  { params }: { params: { id: string } }
) {
  try {
    const body = await request.json();
    const token = request.headers.get("authorization");
    console.log("Creating testimonial via API route");
    console.log("API URL:", API_URL);
    const response = await fetch(`${API_URL}/testimonials/${params.id}`, {
      method: "PUT",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
        ...(token && { Authorization: token }),
      },
      body: JSON.stringify(body),
    });

    const { status, body: data } = await parseLaravelResponse(response);

    if (status !== 200) {
      return NextResponse.json(data, { status });
    }

    return NextResponse.json({
      success: true,
      message: "Testimonial updated successfully",
      data: data.data,
    });
  } catch (error) {
    console.error("Testimonial update error:", error);
    return NextResponse.json(
      { success: false, message: "Internal server error" },
      { status: 500 }
    );
  }
}

export async function DELETE(
  request: NextRequest,
  { params }: { params: { id: string } }
) {
  try {
    const token = request.headers.get("authorization");

    const response = await fetch(`${API_URL}/testimonials/${params.id}`, {
      method: "DELETE",
      headers: {
        Accept: "application/json",
        ...(token && { Authorization: token }),
      },
    });

    const { status, body: data } = await parseLaravelResponse(response);

    if (status !== 200) {
      return NextResponse.json(data, { status });
    }

    return NextResponse.json({
      success: true,
      message: "Testimonial deleted successfully",
    });
  } catch (error) {
    console.error("Testimonial delete error:", error);
    return NextResponse.json(
      { success: false, message: "Internal server error" },
      { status: 500 }
    );
  }
}
