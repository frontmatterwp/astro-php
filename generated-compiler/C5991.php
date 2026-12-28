<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5991 {
public static function f5991($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C6039::f6039(($l2 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) << (2 & 31)) & 0xFFFFFFFF;
$l4 = 0;
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$l5 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t2 = ($l1 === 0);
if ($t2) { break 2; }
do {
$t3 = $l3; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = unpack('V', $__astroCompiler_M, $t3)[1];
if ($t4) { break 1; }
$l5 = __add64($l5, -32);
$l1 = ($l1 + 4294967292) & 0xFFFFFFFF;
$l3 = ($l3 + 4) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t5 = $l3; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l0 + 8; $t7 = __sub64(((__ctz32((unpack('V', $__astroCompiler_M, $t5)[1])))), $l5); if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
$l4 = 1;
} while (false);
$t8 = $l0; $t9 = $l4; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
__st64($__astroCompiler_M, $t8, $t9);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
