<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6485 {
public static function f6485($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l2 = 0;
do {
$t0 = $l0 + 64; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = $l1 + 64; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t0])) !== (ord($__astroCompiler_M[$t1])));
if ($t2) { break 1; }
$t3 = C6288::f6288(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
$t5 = $l0 + 65; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = $l1 + 65; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ((ord($__astroCompiler_M[$t5])) !== (ord($__astroCompiler_M[$t6])));
if ($t7) { break 1; }
$t8 = $l0 + 66; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = $l1 + 66; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ((ord($__astroCompiler_M[$t8])) !== (ord($__astroCompiler_M[$t9])));
if ($t10) { break 1; }
$t11 = $l0 + 67; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = $l1 + 67; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ((ord($__astroCompiler_M[$t11])) !== (ord($__astroCompiler_M[$t12])));
if ($t13) { break 1; }
$t14 = C6282::f6282(($l0 + 36) & 0xFFFFFFFF, ($l1 + 36) & 0xFFFFFFFF);
$t15 = ($t14 === 0);
if ($t15) { break 1; }
$t16 = C6279::f6279(($l0 + 40) & 0xFFFFFFFF, ($l1 + 40) & 0xFFFFFFFF);
$t17 = ($t16 === 0);
if ($t17) { break 1; }
$t18 = C6467::f6467(($l0 + 44) & 0xFFFFFFFF, ($l1 + 44) & 0xFFFFFFFF);
$t19 = ($t18 === 0);
if ($t19) { break 1; }
$t20 = C6280::f6280(($l0 + 48) & 0xFFFFFFFF, ($l1 + 48) & 0xFFFFFFFF);
$t21 = ($t20 === 0);
if ($t21) { break 1; }
$t22 = $l1 + 52; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l3 = unpack('V', $__astroCompiler_M, $t22)[1];
do {
do {
$t23 = $l0 + 52; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = ((unpack('V', $__astroCompiler_M, $t23)[1]) === 0);
if ($t24) { break 1; }
$t25 = ($l3 === 0);
if ($t25) { break 3; }
$t26 = C6455::f6455(($l0 + 52) & 0xFFFFFFFF, ($l1 + 52) & 0xFFFFFFFF);
$t27 = $t26;
if ($t27) { break 2; }
break 3;
} while (false);
$t28 = $l3;
if ($t28) { break 2; }
} while (false);
$t29 = $l0 + 68; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$t30 = $l1 + 68; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$t31 = ((ord($__astroCompiler_M[$t29])) !== (ord($__astroCompiler_M[$t30])));
if ($t31) { break 1; }
$t32 = $l0 + 69; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$t33 = $l1 + 69; if ($t33 < 0 || $t33 + 1 > $__astroCompiler_N) __oob($t33);
$l2 = (int)(((ord($__astroCompiler_M[$t32])) === (ord($__astroCompiler_M[$t33]))));
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
