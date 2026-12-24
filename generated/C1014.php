<?php
namespace AstroPHP\Internal\Generated;
final class C1014 {
public static function f1014($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l4 === 4294967295);
if ($t1) { break 1; }
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
break 2;
} while (false);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l5 = unpack('V', $__astroPHP_M, $t3)[1];
} while (false);
do {
do {
do {
do {
$t4 = ($l5 <= $l2);
if ($t4) { break 1; }
do {
do {
$t5 = ($l4 === 4294967295);
if ($t5) { break 1; }
$t6 = $l1 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l5 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l1 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l4 = unpack('V', $__astroPHP_M, $t7)[1];
break 2;
} while (false);
do {
$t8 = $l1 + 4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = ((unpack('V', $__astroPHP_M, $t8)[1]) === 1);
if ($t9) { break 1; }
$l5 = 0;
$l4 = 4;
break 2;
} while (false);
$l5 = 1;
$l4 = ($l1 + 8) & 0xFFFFFFFF;
} while (false);
$l4 = $l4;
$l5 = $l5;
$t10 = ($l5 < $l2);
if ($t10) { break 3; }
$l4 = ($l4 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
do {
do {
$l5 = ($l5 - $l2) & 0xFFFFFFFF;
$t11 = $l5;
if ($t11 === 0) { break 1; } elseif ($t11 === 1) { break 2; } else { break 3; }
} while (false);
$t12 = 0 + 1105360; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = $l3 + 8; $t14 = unpack('V', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = 0 + 1105352; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l3; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
break 3;
} while (false);
$t18 = $l3; $t19 = 8589934591; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
$t20 = $l4; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = $l3 + 8; $t22 = unpack('V', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
break 2;
} while (false);
do {
do {
do {
$l6 = $l5;
$t23 = $l6;
if ($t23) { break 1; }
$l7 = 4;
$l8 = 0;
break 2;
} while (false);
C87::f87();
do {
$l8 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$t24 = C83::f83($l8, 4);
$l7 = $t24;
$t25 = $l7;
if ($t25) { break 1; }
$l7 = $l8;
$l8 = 4;
$l9 = 1;
break 3;
} while (false);
$l7 = $l7;
$l8 = $l6;
} while (false);
$l9 = 0;
} while (false);
$l8 = $l8;
$l7 = $l7;
$t26 = $l9;
if ($t26) { break 5; }
do {
do {
$t27 = $l6;
if ($t27) { break 1; }
$l5 = 0;
break 2;
} while (false);
do {
$l5 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$t28 = ($l5 === 0);
if ($t28) { break 1; }
__copy($__astroPHP_M, $l7, $l4, $l5);
} while (false);
$l5 = $l6;
} while (false);
$t29 = $l3 + 8; $t30 = $l5; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l3 + 4; $t32 = $l7; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l3; $t34 = $l8; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
} while (false);
C984::f984($l3);
do {
do {
$t35 = $l1; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = ((unpack('V', $__astroPHP_M, $t35)[1]) === 4294967295);
if ($t36) { break 1; }
$t37 = $l1 + 8; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = ($l2 > (unpack('V', $__astroPHP_M, $t37)[1]));
if ($t38) { break 2; }
$t39 = $l1 + 8; $t40 = $l2; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
break 2;
} while (false);
$t41 = $l2;
if ($t41) { break 1; }
$t42 = $l1 + 4; $t43 = 0; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
} while (false);
C984::f984($l1);
$t44 = $l1 + 8; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$t45 = $l0 + 20; $t46 = unpack('V', $__astroPHP_M, $t44)[1]; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l1; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
$t48 = $l0 + 12; $t49 = unpack('P', $__astroPHP_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
__st64($__astroPHP_M, $t48, $t49);
$t50 = $l3; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
$t51 = $l0; $t52 = unpack('P', $__astroPHP_M, $t50)[1]; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
__st64($__astroPHP_M, $t51, $t52);
$t53 = $l3 + 8; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = $l0 + 8; $t55 = unpack('V', $__astroPHP_M, $t53)[1]; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
break 2;
} while (false);
$t56 = $l1 + 8; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = $l0 + 20; $t58 = unpack('V', $__astroPHP_M, $t56)[1]; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l1; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
$t60 = $l0 + 12; $t61 = unpack('P', $__astroPHP_M, $t59)[1]; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
__st64($__astroPHP_M, $t60, $t61);
$t62 = 0 + 1105352; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
$t63 = $l0; $t64 = unpack('P', $__astroPHP_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
__st64($__astroPHP_M, $t63, $t64);
$t65 = 0 + 1105360; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$t66 = $l0 + 8; $t67 = unpack('V', $__astroPHP_M, $t65)[1]; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
return;
} while (false);
C1872::f1872($l2, $l5, $l5, 1110680);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1851::f1851($l8, $l7);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
