<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2389 {
public static function f2389($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ord($__astroCompiler_M[$t0]);
$t1 = ($l2 + 4294967232) & 0xFFFFFFFF;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 4; } elseif ($t1 === 3) { break 3; } elseif ($t1 === 4) { break 7; } elseif ($t1 === 5) { break 7; } else { break 6; }
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = (unpack('V', $__astroCompiler_M, $t2)[1]) + 84; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ord($__astroCompiler_M[$t3]);
if ($t4) { break 6; }
$l1 = 1;
$l3 = 0;
$l2 = 8;
break 7;
} while (false);
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l4 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l4 + 65; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ord($__astroCompiler_M[$t6]);
if ($t7) { break 5; }
$l2 = 8;
$l1 = 1;
$l3 = 0;
$t8 = $l4 + 8; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = ((unpack('V', $__astroCompiler_M, $t8)[1]) === 0);
if ($t9) { break 6; }
$l5 = ($l4 + 8) & 0xFFFFFFFF;
do {
$t10 = $l4 + 12; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = ((unpack('V', $__astroCompiler_M, $t10)[1]) === 0);
if ($t11) { break 1; }
$t12 = $l0 + 4; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l6 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l0; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
C1056::f1056($l5, $l6, unpack('V', $__astroCompiler_M, $t13)[1]);
$t14 = $l4 + 12; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = unpack('V', $__astroCompiler_M, $t14)[1];
if ($t15) { break 7; }
$t16 = $l6 + 36; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = ((ord($__astroCompiler_M[$t16])) === 0);
if ($t17) { break 6; }
} while (false);
$l3 = 0;
$t18 = $l5; $t19 = 0; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
break 6;
} while (false);
$l2 = 8;
$t20 = $l1 + 4; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l4 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l4 + 8; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$t22 = ((ord($__astroCompiler_M[$t21])) === 31);
if ($t22) { break 2; }
$t23 = C6111::f6111(($l4 + 8) & 0xFFFFFFFF);
$t24 = $t23;
if ($t24) { break 4; }
$l1 = 1;
$l3 = 0;
break 5;
} while (false);
$t25 = $l1 + 4; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l4 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = C6177::f6177($l4);
$t27 = $t26;
if ($t27) { break 3; }
$l1 = 1;
$l3 = 0;
$l2 = 8;
$t28 = $l4 + 8; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$t29 = ((ord($__astroCompiler_M[$t28])) !== 7);
if ($t29) { break 4; }
$t30 = $l4 + 12; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = $l0; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = C2626::f2626(unpack('V', $__astroCompiler_M, $t30)[1], unpack('V', $__astroCompiler_M, $t31)[1]);
$t33 = $t32;
if ($t33) { break 3; }
break 4;
} while (false);
$t34 = $l4 + 72; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$t35 = ord($__astroCompiler_M[$t34]);
if ($t35) { break 2; }
$l1 = 1;
$l3 = 0;
$l4 = ($l4 + 16) & 0xFFFFFFFF;
$t36 = C2729::f2729($l4);
$t37 = $t36;
if ($t37) { break 3; }
$t38 = $l0; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
C1046::f1046($l4, unpack('V', $__astroCompiler_M, $t38)[1]);
$t39 = C2729::f2729($l4);
$t40 = $t39;
if ($t40) { break 2; }
break 3;
} while (false);
$l1 = 1;
$t41 = ($l2 !== 35);
if ($t41) { break 3; }
} while (false);
$l1 = 0;
$l3 = 1;
$l2 = 12;
} while (false);
$t42 = (($l0 + $l2) & 0xFFFFFFFF); if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = (unpack('V', $__astroCompiler_M, $t42)[1]); $t44 = $l3; if ($t43 < 0 || $t43 + 1 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255);
} while (false);
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
