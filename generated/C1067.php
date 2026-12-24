<?php
namespace AstroPHP\Internal\Generated;
final class C1067 {
public static function f1067($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l2 = ord($__astroPHP_M[$t0]);
$t1 = ((($l2 + 4294967248) & 0xFFFFFFFF) < 3);
if ($t1) { break 1; }
do {
do {
$t2 = $l2;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } else { break 1; }
} while (false);
do {
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l3 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l3; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l1 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = ($l1 === 0);
if ($t5) { break 1; }
do {
$t6 = $l0 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t6)[1])) & 0xFFFFFFFF;
$t7 = $l0 + 12; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = ($l1 < (unpack('V', $__astroPHP_M, $t7)[1]));
if ($t8) { break 1; }
C1028::f1028($l0, $l3);
break 2;
} while (false);
$t9 = $l0 + 16; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l3; $t11 = ((unpack('V', $__astroPHP_M, $t9)[1]) + $l1) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
} while (false);
C1029::f1029($l0, ($l3 + 8) & 0xFFFFFFFF);
do {
$t12 = $l3 + 16; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l4 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = ($l4 === 0);
if ($t13) { break 1; }
do {
$t14 = $l4; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l1 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = ($l1 === 0);
if ($t15) { break 1; }
do {
$t16 = $l0 + 8; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t16)[1])) & 0xFFFFFFFF;
$t17 = $l0 + 12; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = ($l1 < (unpack('V', $__astroPHP_M, $t17)[1]));
if ($t18) { break 1; }
C1028::f1028($l0, $l4);
break 2;
} while (false);
$t19 = $l0 + 16; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = $l4; $t21 = ((unpack('V', $__astroPHP_M, $t19)[1]) + $l1) & 0xFFFFFFFF; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
} while (false);
do {
$t22 = $l4 + 12; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l1 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = ($l1 === 0);
if ($t23) { break 1; }
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t24 = $l4 + 8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l2 = unpack('V', $__astroPHP_M, $t24)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
C1031::f1031($l0, $l2);
$l5 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l1 = $l5;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$t25 = $l5;
if ($t25) { continue 1; }
break;
}
} while (false);
$t26 = $l4 + 4; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l1 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = ($l1 === 0);
if ($t27) { break 1; }
do {
$t28 = $l0 + 8; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t28)[1])) & 0xFFFFFFFF;
$t29 = $l0 + 12; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = ($l1 < (unpack('V', $__astroPHP_M, $t29)[1]));
if ($t30) { break 1; }
C1028::f1028($l0, ($l4 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t31 = $l0 + 16; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = $l4 + 4; $t33 = ((unpack('V', $__astroPHP_M, $t31)[1]) + $l1) & 0xFFFFFFFF; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
} while (false);
do {
$t34 = $l3 + 24; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l1 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = ($l1 === 0);
if ($t35) { break 1; }
$l2 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t36 = $l3 + 20; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l1 = unpack('V', $__astroPHP_M, $t36)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l2;
do {
do {
$l1 = $l1;
$t37 = $l1; if ($t37 < 0 || $t37 + 1 > $__astroPHP_N) __oob($t37);
$t38 = ((ord($__astroPHP_M[$t37])) !== 64);
if ($t38) { break 1; }
do {
$t39 = (($l1 + 4) & 0xFFFFFFFF); if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l2 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = $l2; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l4 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = ($l4 === 0);
if ($t41) { break 1; }
do {
$t42 = $l0 + 8; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t42)[1])) & 0xFFFFFFFF;
$t43 = $l0 + 12; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = ($l4 < (unpack('V', $__astroPHP_M, $t43)[1]));
if ($t44) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t45 = $l0 + 16; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = $l2; $t47 = ((unpack('V', $__astroPHP_M, $t45)[1]) + $l4) & 0xFFFFFFFF; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
} while (false);
C1029::f1029($l0, ($l2 + 8) & 0xFFFFFFFF);
$t48 = $l2 + 4; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l4 = unpack('V', $__astroPHP_M, $t48)[1];
$t49 = ($l4 === 0);
if ($t49) { break 2; }
do {
$t50 = $l0 + 8; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t50)[1])) & 0xFFFFFFFF;
$t51 = $l0 + 12; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = ($l4 < (unpack('V', $__astroPHP_M, $t51)[1]));
if ($t52) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
break 3;
} while (false);
$t53 = $l0 + 16; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = $l2 + 4; $t55 = ((unpack('V', $__astroPHP_M, $t53)[1]) + $l4) & 0xFFFFFFFF; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
break 2;
} while (false);
C1029::f1029($l0, $l1);
} while (false);
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l2 = $l5;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$t56 = $l5;
if ($t56) { continue 1; }
break;
}
} while (false);
$t57 = $l3 + 4; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l1 = unpack('V', $__astroPHP_M, $t57)[1];
$t58 = ($l1 === 0);
if ($t58) { break 3; }
do {
$t59 = $l0 + 8; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t59)[1])) & 0xFFFFFFFF;
$t60 = $l0 + 12; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = ($l1 < (unpack('V', $__astroPHP_M, $t60)[1]));
if ($t61) { break 1; }
C1028::f1028($l0, ($l3 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t62 = $l0 + 16; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$t63 = $l3 + 4; $t64 = ((unpack('V', $__astroPHP_M, $t62)[1]) + $l1) & 0xFFFFFFFF; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
return;
} while (false);
do {
$t65 = $l1 + 4; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$l1 = unpack('V', $__astroPHP_M, $t65)[1];
$t66 = $l1; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l2 = unpack('V', $__astroPHP_M, $t66)[1];
$t67 = ($l2 === 0);
if ($t67) { break 1; }
do {
$t68 = $l0 + 8; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t68)[1])) & 0xFFFFFFFF;
$t69 = $l0 + 12; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$t70 = ($l2 < (unpack('V', $__astroPHP_M, $t69)[1]));
if ($t70) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t71 = $l0 + 16; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$t72 = $l1; $t73 = ((unpack('V', $__astroPHP_M, $t71)[1]) + $l2) & 0xFFFFFFFF; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
} while (false);
C1029::f1029($l0, ($l1 + 8) & 0xFFFFFFFF);
$t74 = $l1 + 4; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l2 = unpack('V', $__astroPHP_M, $t74)[1];
$t75 = ($l2 === 0);
if ($t75) { break 2; }
do {
$t76 = $l0 + 8; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t76)[1])) & 0xFFFFFFFF;
$t77 = $l0 + 12; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$t78 = ($l2 < (unpack('V', $__astroPHP_M, $t77)[1]));
if ($t78) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t79 = $l0 + 16; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$t80 = $l1 + 4; $t81 = ((unpack('V', $__astroPHP_M, $t79)[1]) + $l2) & 0xFFFFFFFF; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255); $__astroPHP_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroPHP_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroPHP_M[$t80 + 3] = chr(($t81 >> 24) & 255);
return;
} while (false);
$t82 = ($l2 <= 47);
if ($t82) { break 2; }
C1072::f1072($l0, $l1);
} while (false);
return;
} while (false);
C1902::f1902(1110844);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
