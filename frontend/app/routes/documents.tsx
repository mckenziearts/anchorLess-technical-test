import { useState, useEffect, useCallback } from "react";
import { useNavigate } from "react-router";
import { DocumentCard } from "~/components/DocumentCard";
import { fetchDocuments, uploadDocument, deleteDocument, clearToken } from "~/lib/api";
import type { Category, DocumentsResponse } from "~/types";

const CATEGORIES = [
  { id: "identity" as Category, title: "Identity documents", description: "Passport or ID card, valid for at least 6 months." },
  { id: "photos" as Category, title: "Photos", description: "Passport type, recent, and in good condition." },
  { id: "supporting" as Category, title: "Supporting documents", description: "Any additional documents to support your application." },
];

export default function Documents() {
  const navigate = useNavigate();
  const [documents, setDocuments] = useState<DocumentsResponse["data"]["documents"]>({
    identity: [],
    photos: [],
    supporting: [],
  });
  const [total, setTotal] = useState(0);
  const [loading, setLoading] = useState(true);
  const [deleting, setDeleting] = useState<string | null>(null);

  const loadDocuments = useCallback(async () => {
    try {
      const res = await fetchDocuments();
      if (!res.success) throw new Error();
      setDocuments(res.data.documents);
      setTotal(res.data.total);
    } catch {
      clearToken();
      navigate("/");
    } finally {
      setLoading(false);
    }
  }, [navigate]);

  useEffect(() => {
    loadDocuments();
  }, [loadDocuments]);

  const handleUpload = async (file: File, category: Category) => {
    await uploadDocument(file, category);
    await loadDocuments();
  };

  const handleDelete = async (mediaId: string) => {
    setDeleting(mediaId);
    try {
      await deleteDocument(mediaId);
      await loadDocuments();
    } finally {
      setDeleting(null);
    }
  };

  const handleLogout = () => {
    clearToken();
    navigate("/");
  };

  if (loading) {
    return <p className="text-center mt-10 text-gray-500">Loading...</p>;
  }

  return (
    <main className="max-w-5xl mx-auto p-6">
      <header className="flex items-center justify-between pb-5 border-b border-gray-200">
        <div className="flex gap-3">
          <img
            src="https://anchorless.io/builder-assets/api/v1/image/assets%2F1961e426a4c24256b0bf32de6a12ec6e%2F2f2f0c2e63604d9e9d75d2d24e07d8ef"
            alt="AnchorLess"
            className="h-6"
          />
          <h1 className="text-lg text-blue-500 font-medium">Visa Folder</h1>
        </div>
        <button onClick={handleLogout} className="text-sm text-gray-500 hover:underline">
          Logout
        </button>
      </header>

      <div className="mt-6">
        <div className="flex items-center justify-between mb-4">
          <h2 className="text-base font-medium text-gray-900">Essential documents to be reviewed</h2>
          <span className="text-sm text-gray-500">{total} file{total !== 1 ? "s" : ""} uploaded</span>
        </div>

        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
          {CATEGORIES.map((config) => (
            <DocumentCard
              key={config.id}
              config={config}
              files={documents[config.id]}
              onUpload={(file) => handleUpload(file, config.id)}
              onRemove={handleDelete}
              deleting={deleting}
            />
          ))}
        </div>
      </div>
    </main>
  );
}
