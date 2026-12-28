<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3511 {
public static function f3511($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
do {
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) > 1);
if ($t1) { break 1; }
$t2 = C3948::f3948(($l0 + 152) & 0xFFFFFFFF);
$l2 = $t2;
$t3 = ($l2 === 0);
if ($t3) { break 1; }
C3536::f3536($l0, $l2);
break 2;
} while (false);
C3949::f3949(($l1 + 12) & 0xFFFFFFFF, $l0);
do {
$t4 = $l1 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = ((unpack('V', $__astroCompiler_M, $t4)[1]) !== 1);
if ($t5) { break 1; }
$t6 = $l1 + 20; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l2 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l1 + 16; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l3 = unpack('V', $__astroCompiler_M, $t7)[1];
C3950::f3950(($l1 + 24) & 0xFFFFFFFF, $l0);
$t8 = C3951::f3951($l3, $l2, ($l1 + 24) & 0xFFFFFFFF, ($l1 + 36) & 0xFFFFFFFF);
C3536::f3536($l0, $t8);
break 2;
} while (false);
$t9 = $l0 + 288; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$l4 = unpack('P', $__astroCompiler_M, $t9)[1];
$t10 = C3952::f3952(($l4 & 0xFFFFFFFF), ((__shru64($l4, 32)) & 0xFFFFFFFF));
C3536::f3536($l0, $t10);
} while (false);
$__astroCompiler_G0 = ($l1 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
