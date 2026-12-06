import { __ } from "@wordpress/i18n";
import { useBlockProps, InspectorControls } from "@wordpress/block-editor";
import {
  PanelBody,
  RangeControl,
  SelectControl,
  TextControl,
  Spinner,
} from "@wordpress/components";
import { useState, useEffect } from "@wordpress/element";
import apiFetch from "@wordpress/api-fetch";
import { addQueryArgs } from "@wordpress/url";
import "./editor.scss";

export default function Edit({ attributes, setAttributes, context }) {
  const { perPage, order, orderBy, parentId } = attributes;
  const [pages, setPages] = useState([]);
  const [isLoading, setIsLoading] = useState(false);
  const blockProps = useBlockProps();
  const resolvedParentId = parentId > 0 ? parentId : (context?.postId ?? 0);

  useEffect(() => {
    if (!resolvedParentId) return;

    setIsLoading(true);

    apiFetch({
      path: addQueryArgs("/wp/v2/pages", {
        parent: resolvedParentId,
        per_page: perPage,
        orderby: orderBy,
        order: order.toLowerCase(),
        _embed: true,
      }),
    })
      .then((data) => {
        setPages(data);
        setIsLoading(false);
      })
      .catch(() => {
        setPages([]);
        setIsLoading(false);
      });
  }, [resolvedParentId, perPage, order, orderBy]);

  return (
    <>
      <InspectorControls>
        <PanelBody title={__("Query Settings", "custom-pages-loop")}>
          <TextControl
            label={__("Parent page ID", "custom-pages-loop")}
            value={parentId}
            type="number"
            onChange={(value) => setAttributes({ parentId: parseInt(value) })}
            __next40pxDefaultSize
          />
          <RangeControl
            label={__("Posts per page", "custom-pages-loop")}
            value={perPage}
            onChange={(value) => setAttributes({ perPage: value })}
            min={1}
            max={50}
            __next40pxDefaultSize
          />
          <SelectControl
            label={__("Order", "custom-pages-loop")}
            value={order}
            options={[
              { label: "Ascending", value: "asc" },
              { label: "Descending", value: "desc" },
            ]}
            onChange={(value) => setAttributes({ order: value })}
            __next40pxDefaultSize
          />
          <SelectControl
            label={__("Order by", "custom-pages-loop")}
            value={orderBy}
            options={[
              { label: "Menu order", value: "menu_order" },
              { label: "Title", value: "title" },
              { label: "Date", value: "date" },
              { label: "Modified", value: "modified" },
            ]}
            onChange={(value) => setAttributes({ orderBy: value })}
            __next40pxDefaultSize
          />
        </PanelBody>
      </InspectorControls>

      <div {...blockProps}>
        {isLoading && <Spinner />}

        {!isLoading && pages.length === 0 && (
          <p style={{ color: "#999", padding: "1rem" }}>
            {__("No child pages found.", "custom-pages-loop")}
          </p>
        )}

        {!isLoading && pages.length > 0 && (
          <ul className="custom-pages-loop">
            {pages.map((page) => {
              const image =
                page?._embedded?.["wp:featuredmedia"]?.[0]?.source_url ?? null;
              const excerpt =
                page?.excerpt?.rendered
                  ?.replace(/<[^>]+>/g, "")
                  .replace(/\s+/g, " ")
                  .trim() ?? "";

              return (
                <li key={page.id} className="loop-item">
                  <a>
                    {image ? (
                      <img src={image} alt={page.title.rendered} />
                    ) : (
                      <div className="no-image" />
                    )}
                    <div className="custom-pages-loop-content">
                      <div className="custom-pages-loop-title">
                        {page.title.rendered}
                      </div>
                      {excerpt && (
                        <div className="custom-pages-loop-excerpt">
                          {excerpt}
                        </div>
                      )}
                    </div>
                    <div className="learn-more">Learn more</div>
                  </a>
                </li>
              );
            })}
          </ul>
        )}
      </div>
    </>
  );
}
