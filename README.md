# camaliga

Version 14.2.5

A carousel/gallery/map/list extension that can use the TYPO3 categories and different jQuery-plugins like Slick.
Bootstrap 5 support. Indexer for ke_search. Many features.

You find the documentation at docs.typo3.org:
https://docs.typo3.org/p/quizpalme/camaliga/master/en-us/
and
https://docs.typo3.org/p/quizpalme/camaliga/master/de-de/


Version 13.0:
- Refactored with the rector tool.
- Setting errorId added: if no uid given, a redirect to an error page can be configured.
- Ignore validation in show and showExtended action removed!

Version 13.0.1/2/3/4/5:
- Sorting in the backend module works now again.
- Bugfix: backend preview.
- Bugfix: old TYPO3 fields removed.
- Bugfix: data handler hook.
- Bugfix for sql_mode=only_full_group_by.
- Bugfix: prevent warnings.

Version 13.1:
- First version for TYPO3 13.
- SwitchableControllerActionsPluginUpdater (update script) removed.

Version 13.1.1/2:
- Bugfix: tasks fixed for TYPO3 13.

Version 13.1.3:
- Bugfix: plugin wizard.

Version 13.1.4/5:
- Documentation.

Version 13.2.0:
- Refactoring. You need to use "Flush TYPO3 and PHP Cache"!

Version 13.2.2:
- New home url: https://github.com/fixpunkt-com/camaliga
- Bugfix: don’t show every category if there is no category at the result list.

Version 13.2.3:
- Bugfix: fancybox-action repaired.

Version 13.2.5/6:
- Upgrade script added again.

Version 14.0.0:
- Breaking: Migration from list_type to CType.
 
Version 14.1.0:
- First version for TYPO3 14.

Version 14.1.1:
- Bugfix: missing settings after redirect.

Version 14.2.0:
- TypoScript files renamed to .typoscript
- File-uploads works now with TYPO3 methods.

Version 14.2.3:
- Migration-script for list_type to CType added again.
- Bugfix: backend-module-icon
- Bugfix: empty array warning.

Version 14.2.5:
- Bugfix: content-ViewHelper fixed (when using Routing).