import { useState } from "react";
import type { Media } from "~/types";
import { DotsIcon, TrashIcon, PdfIcon } from "./Icons";

interface FileItemProps {
  file: Media;
  onRemove: () => void;
  deleting: boolean;
}

export function FileItem({ file, onRemove, deleting }: FileItemProps) {
  const [showMenu, setShowMenu] = useState(false);
  const isImage = file.mime_type.startsWith("image/");

  return (
    <div className="flex items-center justify-between p-2 bg-gray-50 rounded-lg group hover:bg-gray-100 transition-colors">
      <div className="flex items-center gap-2 min-w-0 flex-1">
        <div className="shrink-0 size-8 bg-gray-200 rounded flex items-center justify-center overflow-hidden">
          {isImage ? (
            <img src={file.thumb_url || file.url} alt={file.name} className="size-8 object-cover" />
          ) : (
            <PdfIcon />
          )}
        </div>
        <span className="text-sm text-gray-700 truncate">{file.file_name}</span>
      </div>
      <div className="relative">
        <button
          onClick={() => setShowMenu(!showMenu)}
          className="p-1 hover:bg-gray-200 rounded transition-colors"
        >
          <DotsIcon />
        </button>
        {showMenu && (
          <>
            <div className="fixed inset-0 z-10" onClick={() => setShowMenu(false)} />
            <div className="absolute right-0 top-full mt-1 bg-white border border-gray-200 rounded-lg shadow-lg z-20 py-1 min-w-[120px]">
              <button
                onClick={() => { onRemove(); setShowMenu(false); }}
                disabled={deleting}
                className="w-full px-3 py-2 text-left text-sm text-red-600 hover:bg-red-50 flex items-center gap-2 disabled:opacity-50"
              >
                <TrashIcon />
                Delete
              </button>
            </div>
          </>
        )}
      </div>
    </div>
  );
}
