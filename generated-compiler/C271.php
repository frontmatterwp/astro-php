<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C271 {
public static function f271($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) !== 4294967294);
if ($t1) { break 1; }
C7423::f7423(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
C272::f272($l0);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
