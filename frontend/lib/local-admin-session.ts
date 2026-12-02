import type { NextRequest } from "next/server";
import type { BridgeSessionUser } from "./api";

export const LOCAL_ADMIN_COOKIE = "labayh_vercel_admin";

// Local demo sessions are retired. Authentication must be verified by Laravel.
export function encodeLocalAdminSession(_session: unknown): string {
  void _session;
  throw new Error("Local administrator sessions are disabled.");
}

export function readLocalAdminSessionFromValue(_raw?: string): BridgeSessionUser | null {
  void _raw;
  return null;
}

export function readLocalAdminSessionFromRequest(request: NextRequest): BridgeSessionUser | null {
  return readLocalAdminSessionFromValue(request.cookies.get(LOCAL_ADMIN_COOKIE)?.value);
}

function getCookieValue(cookieHeader: string, name: string) {
  return cookieHeader
    .split(";")
    .map((part) => part.trim())
    .find((part) => part.startsWith(`${name}=`))
    ?.slice(name.length + 1);
}

export function readLocalAdminSessionFromHeader(cookieHeader?: string): BridgeSessionUser | null {
  if (!cookieHeader) {
    return null;
  }

  return readLocalAdminSessionFromValue(getCookieValue(cookieHeader, LOCAL_ADMIN_COOKIE));
}
