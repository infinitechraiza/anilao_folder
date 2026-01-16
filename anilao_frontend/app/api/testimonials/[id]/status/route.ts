import { type NextRequest, NextResponse } from "next/server"

const API_BASE_URL = process.env.NEXT_PUBLIC_API_URL || "http://localhost:8000/api"

export async function PATCH(request: NextRequest, { params }: { params: { id: string } }) {
  try {
    const { status } = await request.json()

    if (!["pending", "approved", "rejected"].includes(status)) {
      return NextResponse.json({ success: false, message: "Invalid status value" }, { status: 400 })
    }

    const response = await fetch(`${API_BASE_URL}/testimonials/${params.id}/status`, {
      method: "PATCH",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
        ...(request.headers.get("authorization") && {
          Authorization: request.headers.get("authorization")!,
        }),
      },
      body: JSON.stringify({ status }),
    })

    if (response.status === 401) {
      return NextResponse.json(
        { success: false, message: "Unauthorized" },
        { status: 401 }
      )
    }

    const contentType = response.headers.get("content-type")

    if (!contentType?.includes("application/json")) {
      const text = await response.text()
      console.error("Backend returned HTML:", text)

      return NextResponse.json(
        { success: false, message: "Invalid backend response" },
        { status: 500 }
      )
    }

    const data = await response.json()
    return NextResponse.json(data, { status: response.status })
  } catch (error) {
    console.error("Error updating testimonial status:", error)
    return NextResponse.json({ success: false, message: "Internal server error" }, { status: 500 })
  }
}

