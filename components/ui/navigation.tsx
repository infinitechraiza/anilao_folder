"use client";

import * as React from "react";
import Link from "next/link";
import { usePathname } from "next/navigation";
import { Button } from "@/components/ui/button";
import {
  Sheet,
  SheetContent,
  SheetTrigger,
  SheetTitle,
} from "@/components/ui/sheet";
import { Menu, Waves, User, LogOut, Download } from "lucide-react";
import { cn } from "@/lib/utils";
import { VisuallyHidden } from "@radix-ui/react-visually-hidden";

const navigationItems = [
  { name: "Home", href: "/" },
  { name: "Booking", href: "/booking" },
  { name: "Certification", href: "/certification" },
  { name: "Gallery", href: "/blog" },
];

export function Navigation() {
  const [isOpen, setIsOpen] = React.useState(false);
  const [isLoggedIn, setIsLoggedIn] = React.useState(false);
  const pathname = usePathname();
  const [showInstallButton, setShowInstallButton] = React.useState(false);
  const [deferredPrompt, setDeferredPrompt] = React.useState<any>(null);

  React.useEffect(() => {
    const token = localStorage.getItem("token");
    setIsLoggedIn(!!token);
  }, []);

  React.useEffect(() => {
    const isStandalone = window.matchMedia(
      "(display-mode: standalone)"
    ).matches;
    const isInStandaloneMode = (window.navigator as any).standalone === true;

    console.log(
      "[v0] PWA detection - standalone:",
      isStandalone,
      "iOS standalone:",
      isInStandaloneMode
    );

    if (isStandalone || isInStandaloneMode) {
      setShowInstallButton(false);
      return;
    }

    const handleBeforeInstallPrompt = (e: Event) => {
      console.log("[v0] beforeinstallprompt event fired");
      e.preventDefault();
      setDeferredPrompt(e);
      setShowInstallButton(true);
    };

    const handleAppInstalled = () => {
      console.log("[v0] PWA was installed");
      setShowInstallButton(false);
      setDeferredPrompt(null);
    };

    window.addEventListener("beforeinstallprompt", handleBeforeInstallPrompt);
    window.addEventListener("appinstalled", handleAppInstalled);

    return () => {
      window.removeEventListener(
        "beforeinstallprompt",
        handleBeforeInstallPrompt
      );
      window.removeEventListener("appinstalled", handleAppInstalled);
    };
  }, []);

  const handleInstallClick = async () => {
    console.log("[v0] Install button clicked");

    if (!deferredPrompt) {
      console.log("[v0] No deferred prompt available");
      alert(
        "To install this app:\n\n• Chrome/Edge: Look for the install icon in the address bar\n• Safari: Use 'Add to Home Screen' from the share menu\n• Firefox: Look for the install prompt or use 'Install' from the menu"
      );
      return;
    }

    console.log("[v0] Showing install prompt");
    deferredPrompt.prompt();

    const { outcome } = await deferredPrompt.userChoice;
    console.log("[v0] User choice:", outcome);

    if (outcome === "accepted") {
      console.log("[v0] User accepted the install prompt");
    } else {
      console.log("[v0] User dismissed the install prompt");
    }

    setDeferredPrompt(null);
    setShowInstallButton(false);
  };

  const handleLogout = () => {
    localStorage.removeItem("token");
    localStorage.removeItem("user");
    localStorage.removeItem("redirectAfterLogin");
    localStorage.removeItem("key");
    localStorage.clear();
    setIsLoggedIn(false);
    window.location.href = "/";
  };

  return (
    <header className="bg-white/95 backdrop-blur-sm border-b border-cyan-200 sticky top-0 z-50 shadow-sm">
      <div className="container mx-auto px-4 sm:px-6 lg:px-8">
        <div className="flex items-center justify-between h-16 gap-2">
          <Link
            href="/"
            className="flex items-center gap-3 hover:opacity-80 transition-opacity"
          >
            <img
              src="https://hebbkx1anhila5yf.public.blob.vercel-storage.com/logo-3ELqEflKG9JM1LqUKAwrlDfkC9fdyr.png"
              alt="ASDC Logo"
              className="w-10 h-10 sm:w-12 sm:h-12"
            />
            <div className="md:hidden lg:block">
              <h1 className="text-lg sm:text-xl font-bold text-cyan-800">
                ASDC Anilao
              </h1>
              <p className="text-xs sm:text-sm text-cyan-600">
                Scuba Diving Center
              </p>
            </div>
          </Link>

          <div className="flex items-center gap-2 md:hidden">
            {showInstallButton && (
              <Button
                onClick={handleInstallClick}
                size="sm"
                variant="outline"
                className="border-cyan-300 text-cyan-700 hover:bg-cyan-50 bg-transparent flex items-center gap-1 px-3 py-2"
              >
                <Download className="w-4 h-4" />
                <span className="text-xs">Install</span>
              </Button>
            )}

            <Sheet open={isOpen} onOpenChange={setIsOpen}>
              <SheetTrigger asChild>
                <Button
                  variant="ghost"
                  size="sm"
                  className="text-cyan-700 hover:bg-cyan-50"
                >
                  <Menu className="w-5 h-5" />
                  <span className="sr-only">Open menu</span>
                </Button>
              </SheetTrigger>
              <SheetContent
                side="right"
                className="w-[300px] sm:w-[400px] bg-white"
              >
                <VisuallyHidden>
                  <SheetTitle>Navigation Menu</SheetTitle>
                </VisuallyHidden>

                <div className="flex flex-col h-full">
                  <div className="flex items-center gap-3 pb-6 border-b border-cyan-200">
                    <img
                      src="https://hebbkx1anhila5yf.public.blob.vercel-storage.com/logo-3ELqEflKG9JM1LqUKAwrlDfkC9fdyr.png"
                      alt="ASDC Logo"
                      className="w-10 h-10"
                    />
                    <div>
                      <h2 className="text-lg font-bold text-cyan-800">
                        ASDC Anilao
                      </h2>
                      <p className="text-sm text-cyan-600">
                        Scuba Diving Center
                      </p>
                    </div>
                  </div>

                  <nav className="flex flex-col space-y-4 py-6 mx-12 flex-1">
                    {navigationItems.map((item) => (
                      <Link
                        key={item.name}
                        href={item.href}
                        onClick={() => setIsOpen(false)}
                        className={cn(
                          "text-base font-medium px-4 py-2 rounded-md transition-colors",
                          pathname === item.href
                            ? "text-cyan-700 bg-cyan-50 border-l-4 border-cyan-600"
                            : "text-gray-700 hover:text-cyan-700 hover:bg-cyan-50"
                        )}
                      >
                        {item.name}
                      </Link>
                    ))}
                  </nav>

                  <div className="border-t border-cyan-200 pt-6 space-y-3 m-2">
                    {isLoggedIn ? (
                      <>
                        <Link href="/profile" onClick={() => setIsOpen(false)}>
                          <Button
                            variant="outline"
                            className="w-full border-cyan-300 text-cyan-700 hover:bg-cyan-50 bg-transparent"
                          >
                            <User className="w-3 h-3 mr-2" />
                            Profile
                          </Button>
                        </Link>
                        <Button
                          variant="outline"
                          className="w-full border-red-300 text-red-700 hover:bg-red-50 bg-transparent mt-2"
                          onClick={() => {
                            handleLogout();
                            setIsOpen(false);
                          }}
                        >
                          <LogOut className="w-3 h-3 mr-2" />
                          Logout
                        </Button>
                      </>
                    ) : (
                      <>
                        <Link href="/login" onClick={() => setIsOpen(false)}>
                          <Button
                            variant="outline"
                            className="w-full border-cyan-300 text-cyan-700 hover:bg-cyan-50 bg-transparent"
                          >
                            Login
                          </Button>
                        </Link>
                        <Link href="/register" onClick={() => setIsOpen(false)}>
                          <Button className="w-full bg-cyan-600 hover:bg-cyan-700 text-white">
                            Register
                          </Button>
                        </Link>
                      </>
                    )}
                  </div>

                  <div className="border-t border-cyan-200 pt-4 mt-4">
                    <div className="flex items-center justify-center gap-2 text-cyan-600">
                      <Waves className="w-4 h-4" />
                      <span className="text-sm">Dive into Adventure</span>
                    </div>
                  </div>
                </div>
              </SheetContent>
            </Sheet>
          </div>

          <nav className="hidden md:flex items-center md:space-x-4 lg:space-x-8">
            {navigationItems.map((item) => (
              <Link
                key={item.name}
                href={item.href}
                className={cn(
                  "text-sm font-medium transition-colors hover:text-cyan-600 relative",
                  pathname === item.href
                    ? "text-cyan-700 after:absolute after:bottom-[-4px] after:left-0 after:right-0 after:h-0.5 after:bg-cyan-600"
                    : "text-gray-700"
                )}
              >
                {item.name}
              </Link>
            ))}
          </nav>

          <div className="hidden md:flex items-center gap-2">
            {showInstallButton && (
              <Button
                onClick={handleInstallClick}
                size="sm"
                variant="outline"
                className="border-cyan-300 text-cyan-700 hover:bg-cyan-50 bg-transparent flex items-center"
              >
                <Download className="w-3 h-3" />
                Install App
              </Button>
            )}

            {isLoggedIn ? (
              <div className="flex items-center gap-3">
                <Button
                  variant="ghost"
                  size="sm"
                  className="text-cyan-700 hover:text-cyan-800 hover:bg-cyan-50"
                >
                  <Link href="/profile" className="flex items-center">
                    <User className="w-3 h-3 mr-1" />
                    My Bookings
                  </Link>
                </Button>
                <Button
                  variant="outline"
                  size="sm"
                  onClick={handleLogout}
                  className="border-cyan-300 text-cyan-700 hover:bg-cyan-50 bg-transparent"
                >
                  <LogOut className="w-3 h-3" />
                  Logout
                </Button>
              </div>
            ) : (
              <>
                <Link href="/login">
                  <Button
                    variant="outline"
                    size="sm"
                    className="border-cyan-300 text-cyan-700 hover:bg-cyan-50 bg-transparent"
                  >
                    Login
                  </Button>
                </Link>
                <Link href="/register">
                  <Button
                    size="sm"
                    className="bg-cyan-600 hover:bg-cyan-700 text-white"
                  >
                    Register
                  </Button>
                </Link>
              </>
            )}
          </div>
        </div>
      </div>
    </header>
  );
}
