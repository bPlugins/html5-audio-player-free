/**
 * True when a block must get a new uniqueId: it has none yet (a new block, which still has the "uniqueId"
 * default) or another block in the editor already uses the same one (a duplicated block). An existing block
 * keeps its saved id, so opening a post does not mark it as changed.
 */
export const needsUniqueId = (clientId, uniqueId) => {
  if (!uniqueId || uniqueId === 'uniqueId') {
    return true;
  }
  const editor = window.wp?.data?.select('core/block-editor');
  if (!editor) {
    return false;
  }
  return editor.getClientIdsWithDescendants().some((other) => other !== clientId && editor.getBlockAttributes(other)?.uniqueId === uniqueId);
};
