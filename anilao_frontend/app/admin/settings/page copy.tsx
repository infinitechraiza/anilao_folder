"use client";

import type React from "react";

import { useState, useEffect } from "react";
import { Button } from "@/components/ui/button";
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@/components/ui/card";
import { Badge } from "@/components/ui/badge";
import { Tabs, TabsContent, TabsList, TabsTrigger } from "@/components/ui/tabs";
import {
  Calendar,
  MapPin,
  Star,
  Mail,
  BookOpen,
  TrendingUp,
  CheckCircle,
  XCircle,
  AlertCircle,
  Eye,
  MoreHorizontal,
  Phone,
  Award,
  Clock,
  Activity,
  Edit,
  Save,
} from "lucide-react";
import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuItem,
  DropdownMenuTrigger,
} from "@/components/ui/dropdown-menu";
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogFooter,
  DialogHeader,
  DialogTitle,
  DialogTrigger,
} from "@/components/ui/dialog";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Textarea } from "@/components/ui/textarea";
import DiverLoader from "@/components/diver-loader";
import { toast } from "@/components/ui/toast";
import { useRouter } from "next/navigation";

interface UserProfile {
  id: number;
  name: string;
  lastName: string;
  email: string;
  phone?: string;
  bio?: string;
  emergency_contact?: string;
  diving_experience?: string;
  current_certification_level?: string;
}

export default function AdminDashboard() {
  const [user, setUser] = useState<UserProfile | null>(null);
  const router = useRouter();
  const [authorized, setAuthorized] = useState(false);
  const [isEditDialogOpen, setIsEditDialogOpen] = useState(false);
  const [isUpdating, setIsUpdating] = useState(false);

  const [editForm, setEditForm] = useState({
    name: "",
    email: "",
    phone: "",
    emergency_contact_name: "",
    emergency_contact_phone: "",
    medical_conditions: "",
    diving_experience: "",
    current_certification_level: "",
  });

  useEffect(() => {
    fetchProfileData();
  }, []);

  const fetchProfileData = async () => {
    try {
      const token = localStorage.getItem("token");
      if (!token) {
        toast({
          title: "Authentication required",
          description: "Please log in to view your profile.",
          variant: "destructive",
        });
        router.push("/login");

        return;
      }

      const response = await fetch("/api/profile", {
        headers: {
          Authorization: `Bearer ${token}`,
          "Content-Type": "application/json",
        },
      });

      const data = await response.json();

      if (response.ok && data.success) {
        setUser(data.user);

        // Set form data for editing
        setEditForm({
          name: data.user.name || "",
          email: data.user.email || "",
          phone: data.user.phone || "",
          emergency_contact_name: data.user.emergency_contact_name || "",
          emergency_contact_phone: data.user.emergency_contact_phone || "",
          medical_conditions: data.user.medical_conditions || "",
          diving_experience: data.user.diving_experience || "",
          current_certification_level:
            data.user.current_certification_level || "",
        });
      } else {
        toast({
          title: "Error",
          description: data.message || "Failed to fetch profile data",
          variant: "destructive",
        });
      }
    } catch (error) {
      console.error("Error fetching profile data:", error);
      toast({
        title: "Error",
        description: "Something went wrong while fetching your profile.",
        variant: "destructive",
      });
    }
  };

  const handleUpdateProfile = async (e: React.FormEvent) => {
    e.preventDefault();
    setIsUpdating(true);

    try {
      const token = localStorage.getItem("token");
      if (!token) {
        toast({
          title: "Authentication required",
          description: "Please log in to update your profile.",
          variant: "destructive",
        });
        setIsUpdating(false);
        return;
      }

      const response = await fetch("/api/update-profile", {
        method: "PUT",
        headers: {
          "Content-Type": "application/json",
          Authorization: `Bearer ${token}`,
        },
        body: JSON.stringify(editForm),
      });

      const data = await response.json();
      console.log("Update profile response:", data);
      console.log("Message response:", response.ok);

      if (
        (!/^\+63\d{10}$/.test(editForm.emergency_contact_phone) &&
          !/^\d+$/.test(editForm.emergency_contact_phone)) ||
        (!/^\+63\d{10}$/.test(editForm.phone) && !/^\d+$/.test(editForm.phone))
      ) {
        toast({
          title: "Error",
          description:
            "invalid phone number format. Use +63 XXX XXX XXXX format.",
          variant: "destructive",
        });
        setIsEditDialogOpen(false);
        return;
      }

      if (response.ok) {
        setUser(data.user);
        toast({
          title: "Profile updated",
          description: "Your profile has been successfully updated.",
        });
        setIsEditDialogOpen(false);
      } else {
        toast({
          title: "Error",
          description: data.message || "Failed to update profile",
          variant: "destructive",
        });
      }
    } catch (error) {
      console.error("Error updating profile:", error);
      toast({
        title: "Error",
        description: "Something went wrong while updating your profile.",
        variant: "destructive",
      });
    } finally {
      setIsUpdating(false);
    }
  };

  useEffect(() => {
    const userData = localStorage.getItem("user");
    if (!userData) {
      router.push("/login");
      return;
    }

    const user = JSON.parse(userData);

    if (user.role !== "admin") {
      router.push("/dashboard");
      return;
    } else {
      setAuthorized(true);
    }
  }, [router]);

  if (!authorized) {
    return null;
  }

  return (
    <div className="space-y-6">
      <div>
        <h2 className="text-2xl font-bold text-cyan-900">Dashboard Overview</h2>
        <p className="text-cyan-600">Welcome to ASDC Anilao Admin Panel</p>
      </div>

      <Card className="shadow-lg border-0 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-2xl overflow-hidden">
        <CardHeader className="pb-6 pt-8">
          <div className="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 lg:gap-6">
            <div className="flex flex-col sm:flex-row items-start sm:items-center gap-4 sm:gap-6">
              <div className="relative flex-shrink-0">
                {/* <Avatar className="h-20 w-20 sm:h-24 sm:w-24 border-4 border-white/20 shadow-lg">
                      <AvatarImage src={`https://api.dicebear.com/7.x/initials/svg?seed=${user?.name || "Guest"}`} />
                      <AvatarFallback className="text-xl sm:text-2xl font-bold bg-white/20 text-white">
                        {user?.name?.charAt(0) || "G"}
                      </AvatarFallback>
                    </Avatar> */}
                {/* <Button
                      size="sm"
                      className="absolute -bottom-2 -right-2 h-8 w-8 rounded-full bg-white/20 hover:bg-white/30 border-2 border-white/30"
                    >
                      <Camera className="h-4 w-4" />
                    </Button> */}
              </div>
              <div className="min-w-0 flex-1">
                <CardTitle className="text-2xl sm:text-3xl mb-2 font-bold break-words">
                  {user?.name} {user?.lastName}
                </CardTitle>
                <CardDescription className="flex items-center gap-2 text-blue-100 text-base sm:text-lg mb-2 break-all">
                  <Mail className="w-4 h-4 sm:w-5 sm:h-5 flex-shrink-0" />
                  <span className="truncate">{user?.email}</span>
                </CardDescription>
                {user?.phone && (
                  <CardDescription className="flex items-center gap-2 text-blue-100 text-sm sm:text-base">
                    <Phone className="w-4 h-4 flex-shrink-0" />
                    <span>{user.phone}</span>
                  </CardDescription>
                )}
              </div>
            </div>
            <Dialog open={isEditDialogOpen} onOpenChange={setIsEditDialogOpen}>
              <DialogTrigger asChild>
                <Button className="bg-white/20 hover:bg-white/30 border-white/30 text-white w-full sm:w-auto">
                  <Edit className="w-4 h-4 mr-2" />
                  Edit Profile
                </Button>
              </DialogTrigger>
              <DialogContent className="sm:max-w-[600px] max-h-[80vh] overflow-y-auto">
                <DialogHeader>
                  <DialogTitle>Edit Profile</DialogTitle>
                  <DialogDescription>
                    Update your personal information and diving details.
                  </DialogDescription>
                </DialogHeader>
                <form onSubmit={handleUpdateProfile} className="space-y-6">
                  {/* Basic Information Section */}
                  <div className="space-y-4">
                    <h3 className="text-lg font-semibold text-gray-900 border-b pb-2">
                      Basic Information
                    </h3>
                    <div className="grid grid-cols-2 gap-4">
                      <div>
                        <Label htmlFor="name">Full Name</Label>
                        <Input
                          id="name"
                          value={editForm.name}
                          onChange={(e) =>
                            setEditForm({
                              ...editForm,
                              name: e.target.value,
                            })
                          }
                          required
                        />
                      </div>
                      <div>
                        <Label htmlFor="email">Email Address</Label>
                        <Input
                          id="email"
                          type="email"
                          value={editForm.email}
                          onChange={(e) =>
                            setEditForm({
                              ...editForm,
                              email: e.target.value,
                            })
                          }
                          required
                        />
                      </div>
                    </div>
                    <div>
                      <Label htmlFor="phone">Phone Number</Label>
                      <Input
                        id="phone"
                        value={editForm.phone}
                        onChange={(e) =>
                          setEditForm({
                            ...editForm,
                            phone: e.target.value,
                          })
                        }
                        placeholder="+63 XXX XXX XXXX"
                      />
                    </div>
                  </div>

                  {/* Emergency Contact Section */}
                  <div className="space-y-4">
                    <h3 className="text-lg font-semibold text-gray-900 border-b pb-2">
                      Emergency Contact
                    </h3>
                    <div className="grid grid-cols-2 gap-4">
                      <div>
                        <Label htmlFor="emergency_contact_name">
                          Contact Name
                        </Label>
                        <Input
                          id="emergency_contact_name"
                          value={editForm.emergency_contact_name}
                          onChange={(e) =>
                            setEditForm({
                              ...editForm,
                              emergency_contact_name: e.target.value,
                            })
                          }
                          placeholder="Full name"
                        />
                      </div>
                      <div>
                        <Label htmlFor="emergency_contact_phone">
                          Contact Phone
                        </Label>
                        <Input
                          id="emergency_contact_phone"
                          value={editForm.emergency_contact_phone}
                          onChange={(e) =>
                            setEditForm({
                              ...editForm,
                              emergency_contact_phone: e.target.value,
                            })
                          }
                          placeholder="+63 XXX XXX XXXX"
                        />
                      </div>
                    </div>
                  </div>

                  {/* Medical & Diving Information Section */}
                  <div className="space-y-4">
                    <h3 className="text-lg font-semibold text-gray-900 border-b pb-2">
                      Medical & Diving Information
                    </h3>
                    <div>
                      <Label htmlFor="medical_conditions">
                        Medical Conditions
                      </Label>
                      <Textarea
                        id="medical_conditions"
                        value={editForm.medical_conditions}
                        onChange={(e) =>
                          setEditForm({
                            ...editForm,
                            medical_conditions: e.target.value,
                          })
                        }
                        placeholder="List any medical conditions or allergies..."
                        rows={3}
                      />
                    </div>
                    <div>
                      <Label htmlFor="diving_experience">
                        Diving Experience
                      </Label>
                      <Textarea
                        id="diving_experience"
                        value={editForm.diving_experience}
                        onChange={(e) =>
                          setEditForm({
                            ...editForm,
                            diving_experience: e.target.value,
                          })
                        }
                        placeholder="Describe your diving experience, number of dives, locations..."
                        rows={3}
                      />
                    </div>
                    <div>
                      <Label htmlFor="current_certification_level">
                        Current Certification Level
                      </Label>
                      <Input
                        id="current_certification_level"
                        value={editForm.current_certification_level}
                        onChange={(e) =>
                          setEditForm({
                            ...editForm,
                            current_certification_level: e.target.value,
                          })
                        }
                        placeholder="e.g., Open Water, Advanced Open Water, Rescue Diver"
                      />
                    </div>
                  </div>

                  <DialogFooter>
                    <Button
                      type="button"
                      variant="outline"
                      onClick={() => setIsEditDialogOpen(false)}
                    >
                      Cancel
                    </Button>
                    <Button type="submit" disabled={isUpdating}>
                      {isUpdating ? (
                        <>
                          <Save className="w-4 h-4 mr-2 animate-spin" />
                          Updating...
                        </>
                      ) : (
                        <>
                          <Save className="w-4 h-4 mr-2" />
                          Update Profile
                        </>
                      )}
                    </Button>
                  </DialogFooter>
                </form>
              </DialogContent>
            </Dialog>
          </div>
        </CardHeader>
      </Card>
    </div>
  );
}
