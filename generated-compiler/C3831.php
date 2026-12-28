<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3831 {
public static function f3831($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
C3823::f3823(($l1 + 8) & 0xFFFFFFFF, $l0);
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l0 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = C716::f716($l0, $l2, 1113964, 4);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$l0 = 5;
break 2;
} while (false);
do {
$t4 = C716::f716($l0, $l2, 1113968, 4);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$l0 = 39;
break 2;
} while (false);
do {
$t6 = C716::f716($l0, $l2, 1113972, 7);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$l0 = 49;
break 2;
} while (false);
do {
$t8 = C716::f716($l0, $l2, 1113979, 7);
$t9 = ($t8 === 0);
if ($t9) { break 1; }
$l0 = 46;
break 2;
} while (false);
do {
$t10 = C716::f716($l0, $l2, 1113986, 2);
$t11 = ($t10 === 0);
if ($t11) { break 1; }
$l0 = 53;
break 2;
} while (false);
do {
$t12 = C716::f716($l0, $l2, 1113988, 1);
$t13 = ($t12 === 0);
if ($t13) { break 1; }
$l0 = 50;
break 2;
} while (false);
do {
$t14 = C716::f716($l0, $l2, 1113989, 5);
$t15 = ($t14 === 0);
if ($t15) { break 1; }
$l0 = 52;
break 2;
} while (false);
$t16 = C716::f716($l0, $l2, 1113994, 6);
$l0 = ($t16) ? 51 : 4;
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
