import { useState, useRef } from "react";
import type { Media, Category } from "~/types";
import { FileItem } from "./FileItem";
import { PlusIcon, PdfIcon } from "./Icons";

interface CategoryConfig {
  id: Category;
  title: string;
  description: string;
}

interface DocumentCardProps {
  config: CategoryConfig;
  files: Media[];
  onUpload: (file: File) => Promise<void>;
  onRemove: (mediaId: string) => void;
  deleting: string | null;
}

export function DocumentCard({ config, files, onUpload, onRemove, deleting }: DocumentCardProps) {
  const [selectedFile, setSelectedFile] = useState<File | null>(null);
  const [preview, setPreview] = useState<string | null>(null);
  const [uploading, setUploading] = useState(false);
  const inputRef = useRef<HTMLInputElement>(null);
  const hasFiles = files.length > 0;

  const handleFileSelect = (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (!file) return;

    setSelectedFile(file);

    if (file.type.startsWith("image/")) {
      setPreview(URL.createObjectURL(file));
    } else {
      setPreview(null);
    }
  };

  const handleUpload = async () => {
    if (!selectedFile) return;

    setUploading(true);
    try {
      await onUpload(selectedFile);
      clearSelection();
    } finally {
      setUploading(false);
    }
  };

  const clearSelection = () => {
    setSelectedFile(null);
    setPreview(null);
    if (inputRef.current) inputRef.current.value = "";
  };

  return (
    <div className="bg-white border border-gray-200 rounded-xl p-4 flex flex-col" style={{ minHeight: "260px" }}>
      <div className="mb-3">
        <div className="flex items-start gap-3">
          <div className="flex-1 min-w-0">
            <div className="flex items-center gap-2 flex-wrap">
              <h3 className="font-medium text-gray-900 text-sm">{config.title}</h3>
              {hasFiles && (
                <span className="text-xs text-gray-500 bg-gray-100 px-2 py-0.5 rounded-full whitespace-nowrap">
                  {files.length} file{files.length > 1 ? "s" : ""}
                </span>
              )}
            </div>
            <p className="text-xs text-gray-500 mt-1 leading-relaxed">{config.description}</p>
          </div>
          {!hasFiles && !selectedFile && (
            <div className="shrink-0 size-10 border-2 border-dashed border-gray-300 rounded-lg flex items-center justify-center">
              <PlusIcon />
            </div>
          )}
        </div>
      </div>

      {hasFiles && (
        <div className="space-y-2 mb-3 flex-1">
          {files.map((file) => (
            <FileItem
              key={file.id}
              file={file}
              onRemove={() => onRemove(file.id)}
              deleting={deleting === file.id}
            />
          ))}
        </div>
      )}

      {selectedFile ? (
        <div className="mt-auto border border-gray-200 rounded-lg p-3 space-y-3">
          <div className="flex items-center gap-3">
            <div className="shrink-0 size-10 bg-gray-100 rounded flex items-center justify-center overflow-hidden">
              {preview ? (
                <img src={preview} alt={selectedFile.name} className="size-10 object-cover" />
              ) : (
                <PdfIcon />
              )}
            </div>
            <div className="flex-1 min-w-0">
              <p className="text-sm text-gray-700 truncate">{selectedFile.name}</p>
              <p className="text-xs text-gray-400">{(selectedFile.size / 1024).toFixed(0)} KB</p>
            </div>
            <button onClick={clearSelection} className="text-gray-400 hover:text-gray-600 text-lg">&times;</button>
          </div>
          <button
            onClick={handleUpload}
            disabled={uploading}
            className="w-full bg-blue-600 text-white py-1.5 rounded text-sm hover:bg-blue-700 disabled:opacity-50"
          >
            {uploading ? "Uploading..." : "Upload"}
          </button>
        </div>
      ) : (
        <div
          className="mt-auto border-2 border-dashed border-gray-200 rounded-lg p-4 text-center cursor-pointer hover:border-gray-300 hover:bg-gray-50 transition-all"
          onClick={() => inputRef.current?.click()}
        >
          <input
            ref={inputRef}
            type="file"
            className="hidden"
            accept=".pdf,.png,.jpg,.jpeg"
            onChange={handleFileSelect}
          />
          <p className="text-sm font-medium text-gray-700">Click to upload</p>
          <p className="text-xs text-gray-400 mt-1">PDF, JPG, PNG (max. 4MB)</p>
        </div>
      )}
    </div>
  );
}
