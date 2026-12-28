<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9476 {
public static function f9476($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$l2 = ($l1 + 4294967246) & 0xFFFFFFFF;
$t1 = (($l2 > $l1)) ? 0 : $l2;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 4; } else { break 1; }
} while (false);
C9572::f9572(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
C9643::f9643($l0);
return;
} while (false);
C9644::f9644(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
C9645::f9645(($l0 + 4) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
