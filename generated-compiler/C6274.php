<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6274 {
public static function f6274($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = 0;
do {
$t0 = $l0 + 28; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = $l1 + 28; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t0])) !== (ord($__astroCompiler_M[$t1])));
if ($t2) { break 1; }
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l1 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = ($l3 !== (unpack('V', $__astroCompiler_M, $t4)[1]));
if ($t5) { break 1; }
$t6 = $l0 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l2 = ((unpack('V', $__astroCompiler_M, $t6)[1]) + 4294967216) & 0xFFFFFFFF;
$t7 = $l1 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l0 = unpack('V', $__astroCompiler_M, $t7)[1];
$l1 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t8 = ($l3 !== $l1);
if ($t8) { break 1; }
$l1 = $l3;
break 3;
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 80) & 0xFFFFFFFF;
$t9 = C6439::f6439($l2, $l0);
$l4 = $t9;
$l0 = ($l0 + 80) & 0xFFFFFFFF;
$t10 = $l4;
if ($t10) { continue 1; }
break;
}
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
} while (false);
$l2 = (int)(($l1 >= $l3));
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
