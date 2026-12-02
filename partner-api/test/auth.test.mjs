import test from "node:test";
import assert from "node:assert/strict";
process.env.JWT_SECRET = "test-only-secret-with-at-least-32-characters";
process.env.NODE_ENV = "test";
const { signToken, signRefreshToken, verifyRefreshToken, hashRefreshToken } = await import("../dist/auth.js");
const user = { sub: "00000000-0000-4000-8000-000000000001", role: "partner" };
test("refresh tokens are unique even when issued together", () => {
  const first = signRefreshToken(user);
  const second = signRefreshToken(user);
  assert.notEqual(first, second);
  assert.notEqual(hashRefreshToken(first), hashRefreshToken(second));
  assert.equal(verifyRefreshToken(first).sub, user.sub);
});
test("access token cannot be used as refresh token", () => {
  assert.throws(() => verifyRefreshToken(signToken(user)));
});
test("invalid token is rejected", () => {
  assert.throws(() => verifyRefreshToken("not-a-token"));
});
