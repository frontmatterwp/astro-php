<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C306 {
public static function f306($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l0 = unpack('V', $__astroCompiler_M, $t0)[1];
C140::f140($l0);
do {
$t1 = $l0 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ((unpack('V', $__astroCompiler_M, $t1)[1]) === 4294967295);
if ($t2) { break 1; }
$l1 = ($l0 + 12) & 0xFFFFFFFF;
C7161::f7161($l1);
C7162::f7162($l1);
} while (false);
C264::f264(($l0 + 24) & 0xFFFFFFFF);
C264::f264(($l0 + 36) & 0xFFFFFFFF);
C264::f264(($l0 + 48) & 0xFFFFFFFF);
C264::f264(($l0 + 60) & 0xFFFFFFFF);
C264::f264(($l0 + 72) & 0xFFFFFFFF);
C70::f70($l0, 88, 4);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
