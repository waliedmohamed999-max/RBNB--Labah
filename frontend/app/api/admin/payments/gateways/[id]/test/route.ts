import { NextRequest, NextResponse } from "next/server";
import { assertCsrf, requireAdminSession } from "@/lib/api-security";

export async function POST(request: NextRequest, context: { params: Promise<{ id: string }> }) {
  const authError = await requireAdminSession(request);
  if (authError) return authError;

  const csrfError = assertCsrf(request);
  if (csrfError) return csrfError;
  await context.params;
  return NextResponse.json({ status: 0, message: "اختبار الاتصال الفعلي ببوابة الدفع غير متاح بعد." }, { status: 501 });
}
