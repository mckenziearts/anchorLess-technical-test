import type { Route } from "./+types/home";
import { Login } from "~/auth/login";

export function meta(_args: Route.MetaArgs) {
  return [
    { title: "Login - Visa Folder" },
    { name: "description", content: "Welcome to the visa folder management!" },
  ];
}

export default function Home() {
  return <Login />;
}
