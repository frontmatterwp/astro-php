<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11785 {
public static function f11785($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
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
$t0 = ($l2 > 7);
if ($t0) { break 1; }
$t1 = ($l2 === 0);
if ($t1) { break 6; }
$t2 = $l1; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$t3 = ord($__astroCompiler_M[$t2]);
if ($t3) { break 2; }
$l3 = 0;
break 7;
} while (false);
$l4 = (($l1 + 3) & 0xFFFFFFFF) & 4294967292;
$t4 = ($l4 === $l1);
if ($t4) { break 2; }
$l4 = ($l4 - $l1) & 0xFFFFFFFF;
$l3 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t5 = (($l1 + $l3) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = ((ord($__astroCompiler_M[$t5])) === 0);
if ($t6) { break 7; }
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t7 = ($l4 !== $l3);
if ($t7) { continue 1; }
break;
}
$l5 = ($l2 + 4294967288) & 0xFFFFFFFF;
$t8 = ($l4 > $l5);
if ($t8) { break 4; }
break 3;
} while (false);
$l3 = 1;
$t9 = ($l2 === 1);
if ($t9) { break 4; }
$t10 = $l1 + 1; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = ((ord($__astroCompiler_M[$t10])) === 0);
if ($t11) { break 5; }
$l3 = 2;
$t12 = ($l2 === 2);
if ($t12) { break 4; }
$t13 = $l1 + 2; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = ((ord($__astroCompiler_M[$t13])) === 0);
if ($t14) { break 5; }
$l3 = 3;
$t15 = ($l2 === 3);
if ($t15) { break 4; }
$t16 = $l1 + 3; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = ((ord($__astroCompiler_M[$t16])) === 0);
if ($t17) { break 5; }
$l3 = 4;
$t18 = ($l2 === 4);
if ($t18) { break 4; }
$t19 = $l1 + 4; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$t20 = ((ord($__astroCompiler_M[$t19])) === 0);
if ($t20) { break 5; }
$l3 = 5;
$t21 = ($l2 === 5);
if ($t21) { break 4; }
$t22 = $l1 + 5; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = ((ord($__astroCompiler_M[$t22])) === 0);
if ($t23) { break 5; }
$l3 = 6;
$t24 = ($l2 === 6);
if ($t24) { break 4; }
$t25 = $l1 + 6; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$t26 = ord($__astroCompiler_M[$t25]);
if ($t26) { break 4; }
break 5;
} while (false);
$l5 = ($l2 + 4294967288) & 0xFFFFFFFF;
$l4 = 0;
} while (false);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l3 = ($l1 + $l4) & 0xFFFFFFFF;
$t27 = $l3; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l6 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = (($l3 + 4) & 0xFFFFFFFF); if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l3 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = ((((((16843008 - $l6) & 0xFFFFFFFF) | $l6) & (((16843008 - $l3) & 0xFFFFFFFF) | $l3)) & 2155905152) !== 2155905152);
if ($t29) { break 2; }
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$t30 = ($l4 <= $l5);
if ($t30) { continue 1; }
break;
}
} while (false);
$t31 = ($l2 === $l4);
if ($t31) { break 1; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t32 = (($l1 + $l4) & 0xFFFFFFFF); if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$t33 = ord($__astroCompiler_M[$t32]);
if ($t33) { break 1; }
$l3 = $l4;
break 4;
} while (false);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t34 = ($l2 !== $l4);
if ($t34) { continue 1; }
break;
}
} while (false);
$t35 = $l0 + 4; $t36 = 1; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l0; $t38 = 1; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
return;
} while (false);
do {
$t39 = ((($l3 + 1) & 0xFFFFFFFF) === $l2);
if ($t39) { break 1; }
$t40 = $l0 + 8; $t41 = $l3; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l0 + 4; $t43 = 0; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l0; $t45 = 1; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
return;
} while (false);
$t46 = $l0 + 8; $t47 = $l2; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l0 + 4; $t49 = $l1; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l0; $t51 = 0; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
