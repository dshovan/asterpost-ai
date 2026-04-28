import { PluginSidebar, PluginSidebarMoreMenuItem } from "@wordpress/editor";
import {
  PanelBody,
  Button,
  RadioControl,
  TextareaControl,
  Notice,
  Spinner,
} from "@wordpress/components";
import { useSelect } from "@wordpress/data";
import { useState } from "@wordpress/element";
import { registerPlugin } from "@wordpress/plugins";

const { ajaxUrl, nonce } = window.asterpostAI || {};

const AsterPostSidebar = () => {
  const [format, setFormat] = useState("twitter");
  const [output, setOutput] = useState("");
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState("");
  const [copied, setCopied] = useState(false);

  // post content get from editor
  const postContent = useSelect((select) => {
    return select("core/editor").getEditedPostAttribute("content");
  }, []);

  const handleGenerate = async () => {
    setError("");
    setOutput("");

    if (!postContent || postContent.length < 50) {
      setError("Please write at least 50 characters before generating.");
      return;
    }

    setLoading(true);

    const formData = new FormData();
    formData.append("action", "asterpost_ai_generate");
    formData.append("nonce", nonce);
    formData.append("format", format);
    formData.append("content", postContent);

    try {
      const res = await fetch(ajaxUrl, { method: "POST", body: formData });
      const data = await res.json();

      if (data.success) {
        setOutput(data.data.output);
      } else {
        setError(data.data?.message || "Something went wrong.");
      }
    } catch (e) {
      setError("Request failed. Check your connection.");
    }

    setLoading(false);
  };

  const handleCopy = () => {
    navigator.clipboard.writeText(output).then(() => {
      setCopied(true);
      setTimeout(() => setCopied(false), 1500);
    });
  };

  return (
    <>
      <PluginSidebarMoreMenuItem target="asterpost-ai-sidebar">
        AsterPostAI
      </PluginSidebarMoreMenuItem>

      <PluginSidebar
        name="asterpost-ai-sidebar"
        title="AsterPostAI"
        icon="share"
      >
        <PanelBody title="Select Format" initialOpen={true}>
          <RadioControl
            selected={format}
            options={[
              { label: "Twitter/X Thread", value: "twitter" },
              { label: "TL;DR Summary", value: "tldr" },
              { label: "LinkedIn Post", value: "linkedin" },
              { label: "Email Newsletter", value: "email" },
              { label: "YouTube Script", value: "youtube" },
              { label: "Instagram Captions", value: "instagram" },
              { label: "Facebook Post", value: "facebook" },
            ]}
            onChange={setFormat}
          />
        </PanelBody>

        <div style={{ padding: "16px" }}>
          {error && (
            <Notice status="error" isDismissible={false}>
              {error}
            </Notice>
          )}

          <Button
            variant="primary"
            onClick={handleGenerate}
            disabled={loading}
            style={{ width: "100%", justifyContent: "center" }}
          >
            {loading ? (
              <>
                <Spinner /> Generating…
              </>
            ) : (
              "Generate"
            )}
          </Button>
        </div>

        {output && (
          <PanelBody title="Output" initialOpen={true}>
            <TextareaControl
              value={output}
              onChange={() => {}}
              rows={8}
              style={{ fontSize: "12px" }}
            />
            <Button
              variant="secondary"
              onClick={handleCopy}
              style={{ width: "100%", justifyContent: "center" }}
            >
              {copied ? "Copied!" : "Copy"}
            </Button>
          </PanelBody>
        )}
      </PluginSidebar>
    </>
  );
};

registerPlugin("asterpost-ai", { render: AsterPostSidebar });